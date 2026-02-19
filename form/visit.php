<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Visit Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
    }
    .container {
      max-width: 450px;
      margin: 50px auto;
      padding: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .form-group {
      margin-bottom: 15px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      color: #444;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 8px;
      outline: none;
    }
    input:focus, textarea:focus {
      border-color: #007bff;
    }
    textarea {
      resize: vertical;
      min-height: 80px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #007bff;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Visit Form</h2>
    <form action="" method="POST">
      
      <div class="form-group">
        <label for="visited_area">Visited Area:</label>
        <input type="text" id="visited_area" name="visited_area" maxlength="100" required>
      </div>
      
      <div class="form-group">
        <label for="details_note">Details / Notes:</label>
        <textarea id="details_note" name="details_note" required></textarea>
      </div>
      
      <div class="form-group">
        <label for="visited_date">Visited Date:</label>
        <input type="date" id="visited_date" name="visited_date" required>
      </div>
      
      <button type="submit">Save Visit</button>
    </form>
  </div>

</body>
</html>
