<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Service - Minimalist UI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased p-8">

    <div class="max-w-4xl mx-auto">
        <header class="mb-10 text-center">
            <h1 class="text-3xl font-bold text-blue-600">User Service Dashboard</h1>
            <p class="text-gray-500 mt-2">Integrasi Aplikasi Enterprise - Kelompok</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-semibold mb-4">Uji Coba Login</h2>
                <form id="loginForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="admin@example.com" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Login via REST API
                    </button>
                </form>
                <div id="loginStatus" class="mt-4 text-sm hidden"></div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Data Users</h2>
                    <button id="loadUsers" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded-md text-gray-700 transition">
                        Refresh Data
                    </button>
                </div>
                
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-3 pl-4 pr-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody" class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td colspan="3" class="px-3 py-4 text-sm text-gray-500 text-center">Belum ada data ditarik.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        let bearerToken = '';

        // Handle Login
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const statusDiv = document.getElementById('loginStatus');

            try {
                const response = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                statusDiv.classList.remove('hidden');
                if (response.ok) {
                    bearerToken = data.token;
                    statusDiv.className = 'mt-4 text-sm text-green-600 p-2 bg-green-50 rounded';
                    statusDiv.innerHTML = `Login sukses! Token didapatkan.`;
                    fetchUsers(); // Otomatis load user setelah login
                } else {
                    statusDiv.className = 'mt-4 text-sm text-red-600 p-2 bg-red-50 rounded';
                    statusDiv.innerHTML = data.message || 'Login gagal.';
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });

        // Handle Get Users
        const fetchUsers = async () => {
            const tbody = document.getElementById('userTableBody');
            
            // Karena rute /api/users di middleware auth:sanctum, kita butuh token
            if (!bearerToken) {
                tbody.innerHTML = `<tr><td colspan="3" class="px-3 py-4 text-sm text-red-500 text-center">Silakan login terlebih dahulu.</td></tr>`;
                return;
            }

            tbody.innerHTML = `<tr><td colspan="3" class="px-3 py-4 text-sm text-gray-500 text-center">Loading...</td></tr>`;

            try {
                const response = await fetch('/api/users', {
                    headers: {
                        'Authorization': `Bearer ${bearerToken}`,
                        'Accept': 'application/json'
                    }
                });
                
                const users = await response.json();
                
                if (users.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="3" class="px-3 py-4 text-sm text-gray-500 text-center">Data user kosong.</td></tr>`;
                    return;
                }

                tbody.innerHTML = users.map(user => `
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900">${user.id}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">${user.name}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">${user.email}</td>
                    </tr>
                `).join('');
            } catch (error) {
                console.error('Error:', error);
                tbody.innerHTML = `<tr><td colspan="3" class="px-3 py-4 text-sm text-red-500 text-center">Gagal menarik data.</td></tr>`;
            }
        };

        document.getElementById('loadUsers').addEventListener('click', fetchUsers);
    </script>
</body>
</html>