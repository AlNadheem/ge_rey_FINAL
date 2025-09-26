<?php
require_once('auth/conn.php');

$sql = $db->prepare("SELECT u_date, u_time FROM registration");
$sql->execute();
$appointments = $sql->fetchAll(PDO::FETCH_ASSOC);

/*foreach($appointments as $appointment) { // display all appointment dates for debugging
    echo $appointment['u_date'].' '.$appointment['u_time'];
}*/
?>
<script>
    const bookedSlots = <?php echo json_encode($appointments); ?>; // store each appointment in json format for ez access??
</script>

<!DOCTYPE html>
<html>
<head>
    <title>Book an Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)), url("photos/dog.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 40px;
            max-width: 600px;
            margin: auto;
            color: #fff; 
        }

        h2 {
            color: #333;
            text-align: center;
        }

        form {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color:  #690004; 
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
    
    <form action="appointment_storing.php" method="POST">
        <label for="u_fullname">Full Name:</label><br> <!--should be name of pet, add a column to the database which automatically gets the user's full name-->
        <input type="text" name="u_fullname" required><br><br>

        <label for="u_phone">Phone:</label><br>
        <input type="text" name="u_phone" required><br><br>

        <label for="u_service">Service:</label><br>
        <select name="u_service" required>
            <option value="Long Coat">Long Coat</option>
            <option value="Short Coat">Short Coat</option>
        </select><br><br>

        <label for="u_breed">Pet Breed:</label><br>
        <select name="u_breed" required>
            <option value="Small breed">Small breed</option>
            <option value="Medium breed">Medium breed</option>
            <option value="Large breed">Large breed</option>
            <option value="XLarge breed">XLarge breed</option>
        </select><br><br>

        <label for="u_date">Preferred Date:</label><br>
        <input type="date" name="u_date" required><br><br>
        <?php ?>

        <label for="u_time">Preferred Time:</label><br>
        <select name="u_time" required>
            <option value="09:00 AM">09:00 AM</option>
            <option value="10:00 AM">10:00 AM</option>
            <option value="11:00 AM">11:00 AM</option>
            <option value="01:00 PM">01:00 PM</option>
            <option value="02:00 PM">02:00 PM</option>
            <option value="03:00 PM">03:00 PM</option>
            <option value="04:00 PM">04:00 PM</option>
        </select><br><br>

        <input type="submit" value="Book Appointment">
    </form>
</body>
<script>
    const dateInput = document.querySelector('input[name="u_date"]');
    const timeSelect = document.querySelector('select[name="u_time"]');
    const originalTimeOptions = Array.from(timeSelect.options).map(opt => opt.value); // store all original options

    dateInput.addEventListener('change', () => {
        const selectedDate = dateInput.value;

        // Clear all existing time options
        timeSelect.innerHTML = '';

        // Filter out booked times
        const bookedTimes = bookedSlots
            .filter(slot => slot.u_date === selectedDate)
            .map(slot => slot.u_time);

        // Add only available times
        originalTimeOptions.forEach(time => {
            if (!bookedTimes.includes(time)) {
                const option = document.createElement('option');
                option.value = time;
                option.textContent = time;
                timeSelect.appendChild(option);
            }
        });
    });
</script>
</html>