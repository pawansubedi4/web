<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>array and loop example</h1>
    <?php 
    $subject = ['os','web','dbms','ca'];
    print_r($subject);
    echo '<ol type ="i">';
    for ($i=0;$i<count($subject);$i++){
        echo'<li>'.$subject[$i].'</li>';
    }
    echo '</ol>';
    // repete data with tr
    echo '<table border="1px">';
    echo '<tr> <th>SN</th><th>sub name</th></tr>';
    $i=1;
    foreach($subject as $sub){
        echo '<tr><td>'.$i.'</td><td>'.$sub. '</td></tr>';
        $i++;
    }
    echo '</table>';

    
    ?>
</body>
</html>