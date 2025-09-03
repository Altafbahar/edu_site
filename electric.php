<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IT Form</title>
  <link rel="stylesheet" href="it_form.css" />
  <script>
    function loadGoogleTranslate() {
      new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,de,ar,ps',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false // Prevents automatic popup
      }, 'google_element');
      
      // Force re-display on refresh
      if(sessionStorage.getItem('googleTranslateShown')) {
        document.querySelector('.goog-te-combo').dispatchEvent(new Event('change'));
      }
      sessionStorage.setItem('googleTranslateShown', 'true');
    }
  </script>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
<nav class="navbar">
        <div class="logo">    <img id="logo" src="assets/images/logo.jpg" alt="Logo" style="border-radius50%; width40px; height:40px; margin-left: 0px;">
        </div>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="index.html">About</a></li>
            <li><a href="servindexices.html">Services</a></li>
            <li><a href="index.html">Contact</a></li>
            <li><div style="margin-left: 10px;" >
    <div id="google_element"></div>
    <script src="https://translate.google.com/translate_a/element.js?cb=loadGoogleTranslate"></script>
    <script>
      function loadGoogleTranslate() {
        new google.translate.TranslateElement({
          pageLanguage: 'en', // Default language (English)
          includedLanguages: 'en,de,ar,ps', // Only show English, German, Arabic
          layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_element');
      }
    </script>
  </div></li>
        </ul>
        <div class="burger">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
    </nav>

    
    <h2 class="heading" style="margin-top: 100px;">Welcome to the Software Engineering Department</h2>




<form method="post" class="myform" enctype="multipart/form-data" action="software.php">


    <input type="text" name="txtname" placeholder="Enter your Name">
    <input type="text" name="txtsur" placeholder="Enter your Surname ">
    <input type="text" name="txtemail" placeholder="Enter your Email">
    <input type="text" name="txtphone" placeholder="Enter your Number">
    <input type="file" name="pdf_file" accept="application/pdf" required>
    <input type="submit" value="Submit" name="btnsubmit">
</form>


<?php
if (isset($_POST['btnsubmit'])) {
    $name = $_POST['txtname'];
    $surname = $_POST['txtsur'];
    $email = $_POST['txtemail'];
    $phone = $_POST['txtphone'];

    // Check for uploaded PDF file
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
        $fileTmpPath = $_FILES['pdf_file']['tmp_name'];
        $fileName = $_FILES['pdf_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExtension !== 'pdf') {
            die("Only PDF files are allowed.");
        }

        // Folder where files will be saved (relative to this PHP file)
        $uploadFolder = 'uploads/';
        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0777, true); // create if not exists
        }

        $newFileName = uniqid("pdf_", true) . '.' . $fileExtension;
        $destPath = $uploadFolder . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $pdf_path = $destPath;

            $host = 'sql211.infinityfree.com';
            $username = 'if0_39582736';
            $password = 'Altafbahar1';
            $database = 'if0_39582736_forms';

            
            // Create connection
            $mycon = mysqli_connect($host, $username, $password, $database);
    
    // Check connection
    if (!$mycon) {
        die("Connection failed: " . mysqli_connect_error());
    }
    echo "Connected successfully!"; 
   /* $mycon = mysqli_connect("localhost", "root","", "forms"); */

            // Insert record into newsubmit table
            $sql = "INSERT INTO newsubmit (name, surname, email, phone, pdf_path) VALUES (?, ?, ?, ?, ?)";
            $ps = $mycon->prepare($sql);
            $ps->bind_param("sssss", $name, $surname, $email, $phone, $pdf_path);

            if ($ps->execute()) {
            
            } else {
                echo "Error inserting record: " . $ps->error;
            }

            $ps->close();
            $mycon->close();
        } else {
            echo "Failed to move the uploaded file.";
        }
    } else {
        echo "No PDF file uploaded or upload error.";
    }
}
?>
<div class="button-container">
  <a href="fees.html">
    <button type="button">Pay the Fees Here</button>
  </a>
</div>

<footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 Your Company. All rights reserved.</p>
            <div class="footer-links">
                <a href="privacy.html">>Privacy Policy and Terms of Service</a>
              
            </div>
        </div>
    </footer>
    <script src="script1.js"></script>