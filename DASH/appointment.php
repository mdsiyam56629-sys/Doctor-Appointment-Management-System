<html>
<?php 
include('nav.php');
?>

<div class="container bg-white p-6 rounded-md mx-auto">
  <table class="w-full border-collapse">
    <thead>
      <tr>
        <th class="border border-gray-400 px-4 py-2">#</th>
        <th class="border border-gray-400 px-4 py-2">Appointment Number</th>
        <th class="border border-gray-400 px-4 py-2">Patient Name</th>
        <th class="border border-gray-400 px-4 py-2">Mobile Number</th>
        <th class="border border-gray-400 px-4 py-2">Email</th>
        <th class="border border-gray-400 px-4 py-2">Status</th>
        <th class="border border-gray-400 px-4 py-2">Action</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="border border-gray-400 px-4 py-2">1</td>
        <td class="border border-gray-400 px-4 py-2">APPT001</td>
        <td class="border border-gray-400 px-4 py-2">John Doe</td>
        <td class="border border-gray-400 px-4 py-2">1234567890</td>
        <td class="border border-gray-400 px-4 py-2">johndoe@example.com</td>
        <td class="border border-gray-400 px-4 py-2">Confirmed</td>
        <td class="border border-gray-400 px-4 py-2">
          <button class="px-4 py-2 bg-blue-500 text-white rounded">Edit</button>
          <button class="px-4 py-2 bg-red-500 text-white rounded ml-2">Delete</button>
        </td>
      </tr>
      <tr>
        <td class="border border-gray-400 px-4 py-2">2</td>
        <td class="border border-gray-400 px-4 py-2">APPT002</td>
        <td class="border border-gray-400 px-4 py-2">Jane Smith</td>
        <td class="border border-gray-400 px-4 py-2">9876543210</td>
        <td class="border border-gray-400 px-4 py-2">janesmith@example.com</td>
        <td class="border border-gray-400 px-4 py-2">Pending</td>
        <td class="border border-gray-400 px-4 py-2">
          <button class="px-4 py-2 bg-blue-500 text-white rounded">Edit</button>
          <button class="px-4 py-2 bg-red-500 text-white rounded ml-2">Delete</button>
        </td>
      </tr>
      <!-- add more rows here as needed -->
    </tbody>
  </table>
</div>


</body>
</html>