<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
        <?php 

            if ($_SERVER['REQUEST_METHOD'] == "POST") {
                $regName = htmlspecialchars($_POST['RegName'] ?? '');
                $RegEmail = htmlspecialchars($_POST['RegEmail'] ?? '');
                $RegPassword = htmlspecialchars($_POST['RegPassword'] ?? '');
                $confirmRegPassword = htmlspecialchars($_POST['confirmRegPassword'] ?? '');

            }
        ?>
        
        <h2>Registration Details</h2>
        <div class="registration-details">
            <table border=1 cellpadding="0">
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                </tr>
                <tr>
                    <td> <?php echo $regName; ?></td>
                    <td> <?php echo $RegEmail; ?></td>
                </tr>

            </table>
            <a href="index.html"  class="go_home"><button>Go to Home</button></a>
    </div>
    
</body>
</html>