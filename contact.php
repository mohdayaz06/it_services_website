if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // ----- AWS RDS DATABASE -----
    $servername = "YOUR_RDS_ENDPOINT_HERE";
    $username = "admin";        // Your RDS username
    $password = "Password123";  // Your RDS password
    $dbname = "it_services_db";

    // Connect to RDS
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("<script>alert('Database connection failed: ".$conn->connect_error."'); window.location.href='index.html';</script>");
    }

    // Insert data into RDS
    $stmt = $conn->prepare("INSERT INTO contact_submissions (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);
    $db_success = $stmt->execute();

    $stmt->close();
    $conn->close();

    // ----- SEND EMAIL -----
    $to = "your-email@example.com"; // Replace with your email
    $subject = "New Contact Form Submission";
    $body = "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message";
    $headers = "From: $email";

    $mail_success = mail($to, $subject, $body, $headers);

    // ----- ALERT USER -----
    if($db_success && $mail_success){
        echo "<script>alert('Thank you, $name. Your message has been saved and emailed successfully.'); window.location.href='index.html';</script>";
    } elseif($db_success && !$mail_success){
        echo "<script>alert('Message saved to database but email failed.'); window.location.href='index.html';</script>";
    } elseif(!$db_success && $mail_success){
        echo "<script>alert('Email sent but failed to save in database.'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Oops! Something went wrong.'); window.location.href='index.html';</script>";
    }
}