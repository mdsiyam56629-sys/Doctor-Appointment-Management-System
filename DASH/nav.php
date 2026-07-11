<?php 
session_start();

if(!isset($_SESSION['user'])){
  header('Location : login.php');
}


?>

<body class='bg-blue-200'>
<nav class="p-6 bg-white flex justify-between mb-6">

    <ul class='flex items-center '>
      <li>
        <a href="./home.php" class="p-3">Dashboard</a>
      </li>
      <li>
        <div class="relative inline-block text-left">
          <div>
            <select onchange='window.location.href=this.value+".php"'
              class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              id="options-menu" aria-expanded="true" aria-haspopup="true">
              Appointment


          </div>

          <div
            class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
            role="menu" aria-orientation="vertical" aria-labelledby="options-menu">
            <div class="py-1" id="appointment" style="display:none" role="none"
              onmouseover="this.style.display='unset';" onmouseout="this.style.display='none';">
              <option value="home"<?php if(basename($_SERVER['REQUEST_URI'])=='nav.php') echo "selected"?>>Dashboard </option>
              <option value='newapp'<?php if(basename($_SERVER['REQUEST_URI'])=='newapp.php') echo "selected"?>><a href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900"
                  role="menuitem">New Appointments</a></option>
              <option value='Totalapp' <?php if(basename($_SERVER['REQUEST_URI'])=='Totalapp.php') echo "selected"?> > <a onmouseover="document.getElementById('appointment').style.display='unset';"
                  href="./Totalapp.php"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900"
                  role="menuitem">Total Appointment</a></option>
              <option value='approve'<?php if(basename($_SERVER['REQUEST_URI'])=='approve.php') echo "selected"?>><a href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900"
                  role="menuitem">Approved Appointment</a></option>
              <option value='cancel'<?php if(basename($_SERVER['REQUEST_URI'])=='cancel.php') echo "selected"?>><a href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900"
                  role="menuitem">Cancelled Appointment</a></option>

              </select>
            </div>
          </div>
        </div>
      </li>
      <li>
        <a href="./search.php" class="p-3">Search</a>
      </li>

    </ul>
    <ul class='flex items-center '>
    <ul>
  <li>
    <a href="#" class="flex items-center p-3">
      <img src="imag1.jpg" alt="User Profile Picture" class="w-12 h-12 rounded-full">
      <span class="ml-2 text-sm font-medium text-gray-900"><?= $_SESSION['user'] ?></span>
    </a>
  </li>
</ul>
      <!-- <li>
                <a href="#" class="p-3">Rohan Pawar</a>
            </li>    -->
      <!-- <li>
                <a href="#" class="p-3">Login</a>
            </li>    -->
      <!-- <li>
                <a href="#" class="p-3">Register</a>
            </li>    -->
      <li>
        <a href="../logout.php" class="p-3">Logout</a>
      </li>
    </ul>
  </nav>
 


  <script src="tailwind.config.js"></script>
