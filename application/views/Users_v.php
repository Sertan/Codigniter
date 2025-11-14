<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kayıt Formu</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #555;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    input:focus {
      border-color: #007bff;
      outline: none;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #007bff;
      border: none;
      border-radius: 5px;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Kayıt Formu</h2>
    <form action="<?php echo base_url('Users/save'); ?>" method="post">
      <label for="ad">Adı</label>
      <input type="text" id="ad" name="ad" placeholder="Adınızı girin" required>

      <label for="soyad">Soyadı</label>
      <input type="text" id="soyad" name="soyad" placeholder="Soyadınızı girin" required>

      <label for="telefon">Telefon</label>
      <input type="tel" id="telefon" name="telefon" placeholder="(5xx) xxx xx xx" required>

      <label for="mail">E-posta</label>
      <input type="email" id="mail" name="mail" placeholder="ornek@mail.com" required>

      <label for="kullanici">Kullanıcı Adı</label>
      <input type="text" id="kullanici" name="kullanici" placeholder="Kullanıcı adınızı girin" required>

      <label for="sifre">Şifre</label>
      <input type="password" id="sifre" name="sifre" placeholder="Şifrenizi girin" required>

      <label for="sifreTekrar">Şifre Tekrarı</label>
      <input type="password" id="sifreTekrar" name="sifreTekrar" placeholder="Şifrenizi tekrar girin" required>

      <button type="submit">Kayıt Ol</button>
    </form>


    <?php print_r($kullanicilar); ?>

    <table border="2px">
      <thead>
        <td>ID</td>
        <td>İsim</td>
        <td>Soyisim</td>
        <td>Email</td>
        <td>Parola</td>
      </thead>
      <tbody> 
<?php foreach ($users as $user) {?>
  
<tr>
  <td><?php echo $user->id; ?></td>
  <td><?php echo $user->name; ?></td>
  <td><?php echo $user->surname; ?></td>
  <td><?php echo $user->email; ?></td>
  <td><?php echo $user->password; ?></td>
</tr>





<?php }?>


      </tbody>
    </table>
  </div>
</body>
</html>

