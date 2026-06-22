<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use App\Jobs\UpdateScheduleStatus;
use Exception;

class ConsumeRabbitMQ extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rabbitmq:consume';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume raw JSON messages from RabbitMQ to update schedule status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $host = env('RABBITMQ_HOST', '127.0.0.1');
        $port = env('RABBITMQ_PORT', 5672);
        $user = env('RABBITMQ_USER', 'guest');
        $password = env('RABBITMQ_PASSWORD', 'guest');
        $queue = env('RABBITMQ_QUEUE', 'booking_updates');

        $this->info("Connecting to RabbitMQ at {$host}:{$port}...");

        $connection = null;
        $attempts = 0;
        $maxAttempts = 10;

        while (!$connection && $attempts < $maxAttempts) {
            try {
                $connection = new AMQPStreamConnection($host, $port, $user, $password);
            } catch (Exception $e) {
                $attempts++;
                $this->warn("Connection failed (attempt {$attempts}/{$maxAttempts}): " . $e->getMessage());
                if ($attempts >= $maxAttempts) {
                    $this->error("Could not connect to RabbitMQ after {$maxAttempts} attempts.");
                    return 1;
                }
                sleep(3);
            }
        }

        $channel = $connection->channel();
        
        // Memastikan queue sudah terdaftar (declare)
        $channel->queue_declare($queue, false, true, false, false);

        $this->info(" [*] Waiting for messages in {$queue}. To exit press CTRL+C");

        $callback = function (AMQPMessage $message) {
            $this->info(" [x] Received raw message: " . $message->body);
            
            try {
                $payload = json_decode($message->body, true);
                
                // Menjalankan job secara synchronous (sync) untuk memperbarui status jadwal
                $job = new UpdateScheduleStatus($payload);
                $job->handle();
                
                $this->info(" [x] Successfully updated schedule status");
                $message->ack();
            } catch (Exception $e) {
                $this->error(" [!] Error processing message: " . $e->getMessage());
                // Nack dan kembalikan ke queue agar bisa di-retry
                $message->nack(false, true);
            }
        };

        // Menetapkan basic_qos (prefetch_count = 1) agar pesan diproses bergantian
        $channel->basic_qos(null, 1, false);
        $channel->basic_consume($queue, '', false, false, false, false, $callback);

        while ($channel->is_consuming()) {
            try {
                $channel->wait();
            } catch (Exception $e) {
                $this->error("Error while waiting: " . $e->getMessage());
                break;
            }
        }

        $channel->close();
        $connection->close();
    }
}
