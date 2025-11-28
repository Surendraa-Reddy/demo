<!--<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#btn").click(function() {
                var uname = $("#uname").val();
                var surname = $("#surname").val();

                if (uname == "" || surname == "") {
                    alert("All fields are required!");
                } else {
                    $.get("process.php", { uname: uname, surname: surname }, function(response, status, xhr) {
                        $("#result").text(response);
                    });
                }
            });
        });
    </script>
</head>
<body>
    <form id="myform">
        <input type="text" placeholder="Enter your name" id="uname"><br><br>
        <input type="text" placeholder="Enter your surname" id="surname"><br><br>
        <input type="button" value="Submit" id="btn">
    </form>
    <br>
    <h1 id="result"></h1>
</body>
</html>-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJAX Image Upload</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>

    <h2>Upload Image with AJAX</h2>

    <form id="uploadForm" enctype="multipart/form-data">
        <input type="file" name="myimage" id="myimage" accept="image/*"><br><br>
        <input type="button" id="uploadBtn" value="Upload">
    </form>

    <br>
    <div id="result"></div>

    <script>
        $(document).ready(function() {
            $("#uploadBtn").click(function() {
                var file = $("#myimage")[0].files[0];  // Get selected file

                if (!file) {
                    alert("Please select an image first!");
                    return;
                }

                var formData = new FormData();
                formData.append("myimage", file);

                $.ajax({
                    url: "upload.php",       // PHP file to handle upload
                    type: "POST",
                    data: formData,
                    contentType: false,      // Important
                    processData: false,      // Important
                    success: function(response) {
                        $("#result").html(response);  // Show response from PHP
                    },
                    error: function() {
                        alert("Error uploading file.");
                    }
                });
            });
        });
    </script>

</body>
</html>

