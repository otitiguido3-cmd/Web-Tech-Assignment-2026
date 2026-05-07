<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submitted Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="php-sheet">
    

    <?php 

    // Checking on the method that the user has used for submitting the file
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        
        // Capturing the inputs from the user
        $firstName = htmlspecialchars($_POST["FirstName"] );
        
        $lastname = htmlspecialchars($_POST["Lastname"]);
        $otherName = htmlspecialchars($_POST["Othername"] ?? ''); //?? '' --->Reduce error by printing an empty space if the user did't make a choice
        $telephone = htmlspecialchars($_POST["Telephone"]);
        $email = htmlspecialchars($_POST['email']);
        if (isset($_POST['gender'])) {
            $gender = htmlspecialchars($_POST['gender'] );
        } else {
            $gender = "Not Selected"; //Prints this line if the user has not selected the gender
        }
        
        $nationality = htmlspecialchars($_POST['nationality']);
        $combination = htmlspecialchars($_POST['subject-combination']);

        if (isset($_FILES['subject-combination'])) {
            $attachment = htmlspecialchars($_FILES['file-attachment']['name']);
        }else {
            $attachment  = "Not Selected";
        }
        
         

    }
    ?>  
 
    
    <h2 class="php-table-header">Submitted Informations</h2>
    <div class="form_submission">
        <table border=1 cellpadding=10 >
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Other Name</th>
            <th>Telephone</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Nationality</th>
            <th>Subject Combination</th>
            <th>Attachment</th>
            
        </tr>
        <tr>
            <td> <?php echo $firstName; ?></td>
            <td> <?php echo $lastname; ?></td>
            <td> <?php echo $otherName; ?></td>
            <td> <?php echo $telephone ?></td>
            <td> <?php echo $gender ?></td>
            <td> <?php echo $email ?></td>
            <td> <?php echo $nationality ?></td>
            <td> <?php echo $combination ?></td>
            <td> <?php echo  $attachment ?></td>
        </tr>

        </table>
    </div>
    <a href="index.html" class= go_home><button>Go to Home</button></a>

</body>

</html>
