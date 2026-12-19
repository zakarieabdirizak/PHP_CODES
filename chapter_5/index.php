

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>
<body>
    <h2 id="title">Welcome to jQuery</h2>

    <p id="message">This is my first practical lesson.</p>

    <button id="change">Change Text</button>
    <button id="color">Change Color</button>
    <button id="hide">Hide</button>
    <button id="show">Show</button>

    <br> <br>

    <h2>jQuery Effects Demo</h2>

    <div id="box" style="background:lightblue; padding:30px;">
        Hello! I am a box.
    </div>
    <br>

    <button id="fadeBtn">Fade Out</button>
    <button id="in">fade in</button>
    <button id="slideBtn">Slide Toggle</button>
    <button id="hideBtn">hide</button>
    <button id="showBtn">Show</button>
    

    <br><br>
    <hr>
    <div id="test" style="background:blue; padding:30px">
        <h1 style="color:white; text-align:center; font-size:30px">
            my name is zakarie
        </h1>
    </div>

    <br>
    <button id=fadeInBtn>in</button>
    <button id="newHide">hide</button>
    <button id="newShow">show</button>
        
    <br>
    <hr>

    <form id="myForm">
        <input type="text" id="username" placeholder="Enter your name">
        <button type="submit">Submit</button>
    </form>

    <p id="result"></p>
    <!-- <script src="https://code.jquery.com/jquery-4.1.0.min.js" integrity="sha256-hjRvPkFLO1JGZFMXGrzdpG6TlsHDyjp4PQeqLWRcMzk=" crossorigin="anonymous"></script> -->

    <script>
        $("#change").on('click',function() {
            $("#message").text("Text Changed Successfully!");
        });
        $("#color").on("click", function() {
            $("#title").css({
                "color": "white",
                "background": "black",
                "padding":"30px"
            });
        });
        $("#hide").on("click", function() {
            $("#message").hide();
        });
        $("#show").on("click", function() {
            $("#message").show();
        });
        //
        $("#fadeBtn").on("click", function () {
            $("#box").fadeOut(1000);
        });
        $("#in").on('click', function(){
            $("#box").fadeIn(2000);
        })
        $("#fadeBtn").on("click", function () {
            $("#box").fadeOut(1000);
        });
        $("#slideBtn").on("click", function () {
            $("#box").slideToggle(500);
        });
        $("#showBtn").on("click", function () {
            $("#box").show();
        });
        $("#hideBtn").on('click', function(){
            $("#box").hide();
        })
        //
        $("#fadeInBtn").on('click', function(){
            $("#test").fadeIn(5000);
        })
        // hide
        $("#newHide").on('click', function(){
            $("#test").hide();
        })
        // show
        $("#newShow").on('click', function (){
            $("#test").show();
        })
        // form
        $("#myForm").on("submit", function(event) {
        event.preventDefault();
        let name = $("#username").val();
        $("#result").text("Welcome " + name);
        });
    </script>
</body>
</html>