<?php
    if(isset($_POST['submit'])){
        $to = $_POST['to'];
        $subject= $_POST['subject'];
        $message= $_POST['message'];
        $headers = "From: example@email.com\r\n" .
           "Reply-To: example@email.com\r\n" .
           "MIME-Version: 1.0\r\n" .
           "Content-Type: text/plain; charset=UTF-8\r\n" .
           "X-Mailer: PHP/" . phpversion();
        if(mail($to , $subject , $message , $headers)){
            echo"<script>alert('Email sent successfully')</script>";
        }else{
            echo"Email failed!";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sendMail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <center>
        <div class="container  mt-5" style="width: 500px">
            <form method="POST">
                <div class="form-group row ">
                    <label for="" class="col-sm-2 col-form-label">To :</label>
                    <div class="col-sm-10 ">
                    <input type="email" class="form-control"  placeholder="To." name="to">
                    </div>
                </div>
                <div class="form-group row mt-3">
                    <label for="" class="col-sm-2 col-form-label">Subject</label>
                    <div class="col-sm-10">
                    <input type="text" class="form-control"  placeholder="Subject" name="subject">
                    </div>
                </div>
                <div class="form-group row mt-3">
                    <label for="" class="col-sm-2 col-form-label">Message</label>
                    <div class="col-sm-10">
                    <textarea class="form-control"  rows="5" placeholder="Write Here!" name="message"></textarea>
                    </div>
                    
                </div>
                <div class="form-group row mt-5 d-flex justify-content-center">
                    <div class="col-sm-10">
                    <button type="submit" class="btn btn-dark" name="submit">Send Mail</button>
                    </div>
                </div>
            </form>

        </div>
    </center>
</body>
</html>