 {{-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hotel Booking</title> --}}
  {{-- <link rel="stylesheet" href="style.css" /> --}}
{{-- 
  <style>
  body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f4;
  margin: 0;
  padding: 0;
}

.container {
  width: 90%;
  max-width: 800px;
  margin: 40px auto;
  background: #fff;
  padding: 20px;
  border-radius: 8px;
}

h1, h2 {
  text-align: center;
}

.booking-form {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin-bottom: 30px;
  gap: 10px;
}

.booking-form label {
  width: 100%;
  margin-top: 10px;
}

.booking-form input {
  width: 48%;
  padding: 10px;
  margin-top: 5px;
  border-radius: 4px;
  border: 1px solid #ccc;
}

.booking-form button {
  padding: 10px 20px;
  margin-top: 20px;
  background-color: #0077cc;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.room-list {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.room {
  padding: 15px;
  border: 1px solid #ddd;
  border-radius: 6px;
  background-color: #fafafa;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.room button {
  background-color: #28a745;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 4px;
  cursor: pointer;
}
</style>
</head> --}}
{{-- <body>
  <div class="container">
    <h1>Hotel Booking</h1>
    
    <div class="booking-form">
      <label for="checkin">Check-in:</label>
      <input type="date" id="checkin" />

      <label for="checkout">Check-out:</label>
      <input type="date" id="checkout" />

      <button onclick="checkAvailability()">Check Availability</button>
    </div>

    <h2>Available Rooms</h2>
    <div id="room-list" class="room-list">
      <!-- Rooms will be dynamically inserted here -->
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html> --}}
{{-- <script

const rooms = [
  { id: 1, name: "Deluxe Room", price: 120 },
  { id: 2, name: "Executive Suite", price: 200 },
  { id: 3, name: "Standard Room", price: 80 },
  { id: 4, name: "Family Room", price: 150 },
];

function checkAvailability() {
  const checkin = document.getElementById("checkin").value;
  const checkout = document.getElementById("checkout").value;

  if (!checkin || !checkout) {
    alert("Please select both check-in and check-out dates.");
    return;
  }

  if (new Date(checkin) >= new Date(checkout)) {
    alert("Check-out must be after check-in.");
    return;
  }

  displayRooms();
}

function displayRooms() {
  const roomList = document.getElementById("room-list");
  roomList.innerHTML = "";

  rooms.forEach(room => {
    const roomDiv = document.createElement("div");
    roomDiv.className = "room";
    roomDiv.innerHTML = `
      <div>
        <h3>${room.name}</h3>
        <p>Price: $${room.price}/night</p>
      </div>
      <button onclick="bookRoom('${room.name}')">Book Now</button>
    `;
    roomList.appendChild(roomDiv);
  });
}

function bookRoom(roomName) {
  alert(`You have booked the ${roomName}. Thank you!`);
}
</script> --}}

<!-- resources/views/home.blade.php -->
@extends('bookings.frontendlayout.frontendlayout')

@section('content')
  <h1>Welcome to Our Hotel</h1>
  <p>Enjoy a luxurious stay with premium service and comfort. Book your room online with ease.</p>
@endsection
