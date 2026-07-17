<?php
$error = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_FILES['cv']['error'] == 0) {
        if ($_FILES['cv']['size'] <= 2 * 1024 * 1024) {
            $types=[
                'application/pdf',
                'application/msword',
                'application/doc',
                'application/txt'
            ];
            if(in_array($_FILES['cv']['type'], $types)) {
                if (move_uploaded_file($_FILES['cv']['tmp_name'], 'cv/' . $_FILES['cv']['name'])) {
                    echo "CV uploaded successfully.";
                }else{
                    $error['cv']="Failed to upload CV.";
                }
            }else{
                $error['cv']="Only PDF, DOC and DOCX files are allowed.";
            }
        }else{
            $error['cv']="Maximum file size is 2 MB.";
        }
    } else {
        $error['cv']="Please select a CV.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>CV Upload</title>
</head>
<body>
<h2>Upload Your CV</h2>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="cv">
    <br>
    <?php echo $error['cv'] ?? ''; ?>
    <br><br>
    <input type="submit" value="Upload CV">
</form>
</body>
</html>