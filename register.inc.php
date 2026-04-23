<?php
include_once("header.php");
?>
<?php
if (isset($_GET["error"])) {
  if($_GET["error"]=="imptyinput"){
    ?>
    <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
  <span class="font-medium">invalid champe</span>
</div>
    <?php
  }
  if($_GET["error"]== "invalideuid"){
   ?>
    <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
  <span class="font-medium">Invalid UserName </span>
</div>
   <?php 
  }
  if($_GET["error"]== "invalidemail"){
    ?>
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
  <span class="font-medium">Invalid email</span>
</div><?php
  }
}
?>
<head>

  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">


<section class="min-h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
    
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
      Inscription
    </h2>

    <form action="test.php" method="POST" class="space-y-4">

      <div>
        <label class="block text-sm font-medium text-gray-700">
          Nom
        </label>
        <input 
          type="text" 
          name="first_name"
          class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
          placeholder="Nom"
         
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">
          Prénom
        </label>
        <input 
          type="text" 
          name="last_name"
          class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
          placeholder="Prénom"
        
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">
          Email
        </label>
        <input 
          type="text" 
          name="email"
          class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
          placeholder="email@gmail.com"
        
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">
          Mot de passe
        </label>
        <input 
          type="password" 
          name="password"
          class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
          placeholder="********"
        
        >
      </div>

      <button 
        type="submit"
        name="signin"
        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition"
      >
        S'inscrire
      </button>

    </form>

  </div>
</section>
<?php
include_once("footer.php");
?>
</body>
