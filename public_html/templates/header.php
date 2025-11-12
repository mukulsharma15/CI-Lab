<?php   
    session_start();
    if(isset($_SESSION['user'])!=""){
      $user_text = 'Logout';
      $user_link = 'logout.php?logout';
    }
    else{
      $user_text = 'Signup / Login';
      $user_link = 'signup.php';
    }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset=utf-8>
  <meta http-equiv=X-UA-Compatible content="IE=edge"> 
  <meta name=viewport content="width=device-width,initial-scale=1"> 
  <meta name=description content="Computational Intelligence Lab"> 
  <meta name=keywords content="cilab, sau, south asian university,Computational Intelligence Lab, computer science"> 
  <link rel="icon" href="images/download.png"/>
  <title><?php print $title; ?></title>

  <link type="text/css" rel="stylesheet" href="css/bootstrap.min.css" media="all" />
  <link type="text/css" rel="stylesheet" href="css/styles.css" media="all" />

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/custom.js"></script>
  <script src="js/scroll.js"></script>


</head>
<!--<body class="<?php print $body_class; ?>">-->

<div class="wrapper">

  <div class="header_row_outer_box">
    <div class="container">
        <div class="row header_row_box">
		
            <!--<div class="col-md-2 col-sm-2 hidden-xs header_left">
				<a href="http://www.sau.int"> <img src="images/download.png"> </a>
             
            </div>-->
            
            <div class="col-md-8 col-sm-8 col-xs-12 header_body">
              <h1 class="header_row_one"> 
                <span class="head_row_one">Computational Intelligence Lab</span>
                <span class="head_row_two"> </span>
             </h1>
			 
			<!--<div class="header_row_two">
			      Department of Computer Science
              </div>-->
			  
			  <div class="header_row_three">
                Department of Computer Science
              </div>
			  
              <div class="header_row_three">
                South Asian University, New Delhi, India
              </div>

			  
            </div>

				<div class="col-md-2 col-sm-2 hidden-xs header_right">
				  <a href="http://www.sau.int"> <img src="images/download.png"> </a>
				</div>
			
          </div>
    </div>
  </div>


<div class="nav_container">
  
  <div class="container">
    <nav class="navbar navbar-default">
      <div class="">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="true">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>  
 </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav">

            <li class="home">
              <a href="http://sau.int/~cilab/">Home</a>
            </li>

                     		
			 <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">People <span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="faculty.php">Faculty Members</a></li>
				<li><a href="associatedfaculty.php">Associated Faculty </a></li>
                <li><a href="research_scholars.php">Research scholars</a></li>
				<li><a href="masters.php">Master's Students</a></li>
				<li><a href="undercons.php">Alumni</a></li>
              </ul>
            </li> 
			
			<li class="research">
              <a href="research.php">Research</a>
            </li>
			
            <li class="publications">
              <a href="publications.php">Publications</a>
            </li>
<!--
            <li class="projects">
                <a href="undercons.php">Projects</a>
            </li>
	-->		
			<li class="achievements">
                <a href="achievements.php">Achievements</a>
            </li>

       		<li class="events">
              <a href="events.php">Events</a>
            </li>
			
			
			<li class="News">
              <a href="cfp.php">Call for papers</a>
            </li>
		
	
            <li class="about_sau">
              <a href="about_sau.php">About Sau</a>
            </li>

            <li class="contact">
              <a href="contact.php">Contact</a>
            </li>
<!--
          <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Download<span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="#"><strong>PerC</strong></a></li>
                <li><a href="#">Fuzzy</a></li>
				<li><a href="#">Evolutionary</a></li>
				<li><a href="#">Reliability</a></li>
              </ul>
            </li> 
-->
          </ul>


        </div><!-- /.navbar-collapse -->
      </div><!-- /.container-fluid -->
    </nav>
  </div>
</div>
