 <?php
$message = ""; // ცვლადი შეტყობინებისთვის (თავიდან ცარიელია)

// ვამოწმებთ, დააჭირა თუ არა მომხმარებელმა ღილაკს "join_btn"
if (isset($_POST['join_btn'])) {
    
    // ვიღებთ ფორმიდან მონაცემებს
    $name = htmlspecialchars($_POST['artist_name']);
    $email = htmlspecialchars($_POST['artist_email']);
    $role = htmlspecialchars($_POST['role']);
    
    

    // ვქმნით მისასალმებელ ტექსტს
    $message = "მადლობა, " . $name . " (" . $role . ")! შენი მეილი (" . $email . ") დაფიქსირდა.";


}
?>



<?php include __DIR__ . '/../src/includes/header.php'; ?>
  <main>

    <section class="hero">
       <h1>შექმენი, იპოვე და გააზიარე <span>მუსიკა</span> ერთ სივრცეში</h1>
       <p>პლატფორმა ქართველი მუსიკოსებისთვის, პროდიუსერებისა და არტისტებისთვის — კოლაბორაციები, ბიტები და ცოცხალი ქომუნითი.</p>
      <a href="#join" class="btn-primary">გახდი პირველი წევრი 🚀</a>
    </section>

    <section class="features">

      <div class="card">
            <h3>🎧 კოლაბორაციები</h3>
            <p>იპოვე ვოკალისტები, ბიტმეიკერები და ინსტრუმენტალისტები შენი შემდეგი ტრეკისთვის.</p>
      </div>

      <div class="card">

            <h3>🎛️ ბიტები და პროდაქშენი</h3>
            <p>გააზიარე შენი ნამუშევრები, მიიღე რეალური ფიდბექი და იპოვე მსმენელი.</p>
      </div>

      <div class="card">
            <h3>⚡ ადრეული წვდომა</h3>
          <p>შემოუერთდი ჩვენს Slack-ს და თავად განსაზღვრე, რა ფუნქციები დაემატება პლატფორმას.</p>
      </div>


    </section>
    

      <section id="join" class="join-section"> 

        <h2>გახდი MusicHub-ის პირველი წევრი</h2>
      

          <?php if ($message != ""): ?>
    <p style="color: #4ade80; font-weight: bold;"><?php echo $message; ?></p>
<?php endif; ?>



          <form method="POST" action="">
          
            <input type="text" name="artist_name" placeholder="შენი სასცენო სახელი" required>
            <input type="email" name="artist_email" placeholder="ელ-ფოსტა" required>
      
            
          <select name="role" required>

                  <option value="" disabled selected>აირჩიე შენი როლი</option>
                  <option value="Beatmaker">Beatmaker</option>
                  <option value="Producer">Producer</option>
                  <option value="Vocalist">Vocalist</option>

           </select>

                        <button type="submit" name="join_btn" class="btn-primary">გაწევრიანება 🚀</button>

          </form>
    </section>


  </main>

<?php include __DIR__ . '/../src/includes/footer.php'; ?>  