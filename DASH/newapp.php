<?php
// session_start();
include('nav.php');

?>



<div class="container bg-white p-6 rounded-md mx-auto">
  <table class="w-full border-collapse">
    <thead>
      <tr>
        <th class="border border-gray-400 px-4 py-2">#</th>
        <!-- <th class="border border-gray-400 px-4 py-2">Appointment Number</th> -->
        <th class="border border-gray-400 px-4 py-2">Patient Name</th>
        <th class="border border-gray-400 px-4 py-2">Mobile Number</th>
        <th class="border border-gray-400 px-4 py-2">Email</th>
        <th class="border border-gray-400 px-4 py-2">Age</th>
        <th class="border border-gray-400 px-4 py-2">Disease</th>
        <th class="border border-gray-400 px-4 py-2">Status</th>
        <th class="border border-gray-400 px-4 py-2">Action</th>
      </tr>
    </thead>
    <tbody>
    <?php 

$sql = "SELECT * from booking WHERE status = 'pending' and doctor ='". $_SESSION['user']."';";
// echo $sql;
include('db.php');

$result = mysqli_query($conn, $sql);

if ($result) {
  while($row =  mysqli_fetch_assoc($result)){
  extract($row);
 echo"     <tr>
        <td class='border border-gray-400 px-4 py-2'>$id</td>
        <td class='border border-gray-400 px-4 py-2'>$username</td>
        <td class='border border-gray-400 px-4 py-2'>$number</td>
        <td class='border border-gray-400 px-4 py-2'>$email</td>
        <td class='border border-gray-400 px-4 py-2'>$age</td>
        <td class='border border-gray-400 px-4 py-2'>$disease</td>

        <td class='border border-gray-400 px-4 py-2'>$status</td>
        <td class='border border-gray-400 px-4 py-2'>
        <form method='post'>
        <input name='id' value='$id' hidden>
          <button type='submit' name='operation' value='Approved' class='px-4 py-2 bg-blue-500 text-white rounded'>Approve</button>
          <button type='submit' name='operation' value='Rejected' class='px-4 py-2 bg-red-500 text-white rounded ml-2'>Reject 
        </td>
        </form>
      </tr>";
}}else{
  echo "No New Appointments";

}

if(isset($_POST['operation'])){
  $sql = "update booking set status = '".$_POST['operation']."' where id ='".$_POST['id']."';";
// echo $sql;
  mysqli_query($conn, $sql);
}
     ?>
    </tbody>
  </table>
</div>


</body>

