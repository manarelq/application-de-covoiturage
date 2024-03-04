<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profiles</title>
    <link reel="stylesheet"href="profpassager.css">
</head>
<body>
    <?php
    // Données factices pour les profils
    $passenger_profile = array(
        "name" => "John Doe",
        "email" => "john@example.com",
        "phone" => "123-456-7890",
        "location" => "New York, USA",
        "past_trips" => array("Trip 1", "Trip 2", "Trip 3"),
        // Ajoutez d'autres données au besoin
    );

    $driver_profile = array(
        "name" => "Jane Smith",
        "email" => "jane@example.com",
        "phone" => "987-654-3210",
        "location" => "San Francisco, USA",
        "car" => array(
            "make" => "Toyota",
            "model" => "Corolla",
            "year" => 2018,
            "license_plate" => "ABC123",
        ),
        "past_trips" => array("Trip 1", "Trip 2", "Trip 3"),
        // Ajoutez d'autres données au besoin
    );
    ?>

    <div class="profile">
        <h2>Passenger Profile</h2>
        <img src="passenger-avatar.jpg" alt="Passenger Avatar">
        <p>Name: <?php echo $passenger_profile['name']; ?></p>
        <p>Email: <?php echo $passenger_profile['email']; ?></p>
        <p>Phone: <?php echo $passenger_profile['phone']; ?></p>
        <p>Location: <?php echo $passenger_profile['location']; ?></p>
        <h3>Past Trips:</h3>
        <ul>
            <?php foreach ($passenger_profile['past_trips'] as $trip) : ?>
                <li><?php echo $trip; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="profile">
        <h2>Driver Profile</h2>
        <img src="driver-avatar.jpg" alt="Driver Avatar">
        <p>Name: <?php echo $driver_profile['name']; ?></p>
        <p>Email: <?php echo $driver_profile['email']; ?></p>
        <p>Phone: <?php echo $driver_profile['phone']; ?></p>
        <p>Location: <?php echo $driver_profile['location']; ?></p>
        <p>Car: <?php echo $driver_profile['car']['make'] . ' ' . $driver_profile['car']['model'] . ' (' . $driver_profile['car']['year'] . ')'; ?></p>
        <p>License Plate: <?php echo $driver_profile['car']['license_plate']; ?></p>
        <h3>Past Trips:</h3>
        <ul>
            <?php foreach ($driver_profile['past_trips'] as $trip) : ?>
                <li><?php echo $trip; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
