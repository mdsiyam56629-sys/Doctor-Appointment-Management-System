<html>
<?php 
include('nav.php');
?>

<div class="bg-blue-200 p-10 mt-4 rounded-md" >
<div class="grid grid-cols-2 gap-4">
  <div id="section1" class="bg-blue-500 p-4 rounded-md ">
    <h2 class="text-white">Total Appoinment</h2>
    <div class="container mx-auto">
    </div>
    <a href='Totalapp.php'>
    <button onclick="window.location.href=('./table.php')" class="mt-4 px-4 py-2 bg-white rounded">View Details</button></a>
    <p class="mt-2"></p>
  </div>
  
  <div id="section2" class="bg-red-500 p-4 rounded-md ">
    <h2 class="text-white">Cancelled Appointment</h2>
    <div class="container mx-auto">
      <!-- content goes here -->
    </div>
    <a href='cancel.php'>
    <button class="mt-4 px-4 py-2 bg-white rounded">View Details</button></a>
    <p class="mt-2"></p>
  </div>
  
  <div id="section3" class="bg-green-500 p-4 rounded-md ">
    <h2 class="text-white">Total Approved</h2>
    <div class="container mx-auto">
      <!-- content goes here -->
    </div>
    <a href='./approve.php'>
    <button class="mt-4 px-4 py-2 bg-white rounded" >View Details</button></a>
    <p class="mt-2"></p>
  </div>
  
  <div id="section4" class="bg-yellow-500 p-4 rounded-md ">
    <h2 class="text-white">Total New Appointment</h2>
    <div class="container mx-auto">
      <!-- content goes here -->
    </div>
    <a href='newapp.php'>
    <button class="mt-4 px-4 py-2 bg-white rounded">View Details</button>
    <p class="mt-2"> </p>
  </div>
</div>
</div>




