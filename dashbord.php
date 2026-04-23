<?php
require_once"connection.php";
$sql = "select * from users";
$stmt = $conn->prepare($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

<div class="min-h-screen flex">
  <!-- Sidebar -->
  <aside class="w-72 bg-white border-r shadow-sm">
    <div class="p-6">
      <h2 class="text-2xl font-bold text-indigo-600">AdminPanel</h2>
    </div>

    <nav class="px-4 space-y-2">
      <a class="flex items-center gap-3 p-3 rounded-xl bg-indigo-50 text-indigo-600 font-medium" href="#">
        Dashboard
      </a>
      <a class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100" href="#">Users</a>
      <a class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100" href="#">Products</a>
      <a class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100" href="#">Orders</a>
      <a class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100" href="#">Analytics</a>
      <a class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100" href="#">Settings</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 p-8">

    <!-- Topbar -->
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-semibold">Dashboard</h1>
      <div class="flex items-center gap-4">
        <input class="border rounded-xl px-4 py-2" placeholder="Search...">
        <div class="w-10 h-10 bg-indigo-600 text-white flex items-center justify-center rounded-full">A</div>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <p class="text-gray-500">Total Users</p>
        <h3 class="text-3xl font-bold mt-2">2,450</h3>
        <span class="text-green-500 text-sm">+12% this month</span>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <p class="text-gray-500">Revenue</p>
        <h3 class="text-3xl font-bold mt-2">$12,540</h3>
        <span class="text-green-500 text-sm">+8% this month</span>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <p class="text-gray-500">Orders</p>
        <h3 class="text-3xl font-bold mt-2">320</h3>
        <span class="text-red-500 text-sm">-3% this month</span>
      </div>
    </div>

    <!-- Two Columns -->
    <div class="grid lg:grid-cols-3 gap-6">

      <!-- Table -->
      <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border">
        <div class="p-5 border-b font-semibold">Latest Orders</div>

<table class="w-full">
<thead class="bg-gray-50 text-left">
<tr>
<th class="p-4">First name</th>
<th class="p-4">Last name</th>
<th class="p-4">Email</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $user): ?>
<tr class="border-t">
<td class="p-4"><?= $user['first_name']; ?></td>
<td class="p-4"><?= $user['last_name']; ?></td>
<td class="p-4"><?= $user['email']; ?></td>
</tr>
<?php endforeach; ?>
</tbody>

</table>
      </div>

      <!-- Activity -->
      <div class="bg-white rounded-2xl shadow-sm border p-5">
        <h3 class="font-semibold mb-4">Recent Activity</h3>

        <div class="space-y-4">
          <div class="border-l-4 border-indigo-500 pl-3">
            <p class="font-medium">New user registered</p>
            <span class="text-sm text-gray-500">2 min ago</span>
          </div>

          <div class="border-l-4 border-green-500 pl-3">
            <p class="font-medium">Order completed</p>
            <span class="text-sm text-gray-500">10 min ago</span>
          </div>

          <div class="border-l-4 border-red-500 pl-3">
            <p class="font-medium">Payment failed</p>
            <span class="text-sm text-gray-500">30 min ago</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

</body>

