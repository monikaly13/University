<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header('Location: SignIn.htm');
    exit;
}
?>
<!DOCTYPE html>
<html>
   <head>
     <title>Admin</title>
     <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="../CSS/dashboard.css">
   </head>

   <body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" id="mab-float-left" class="navbar-toggle collapsed" data-toggle="collapsed" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="dashboard.php">Our University</a>
            </div>
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <div class="dropdown">
                        <button class="btn btn-default mab-button-dropdown" role="button" id="dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <span class="glyphicon glyphicon-user"></span>
                            <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                            <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="dashboard.php" target="_blank">View site</a>
                            </li>
                            <li>
                                <a href="logout.php">Logout</a>
                            </li>
                        </ul>
                    </div>
                </ul>
            </div>
        </div>

    </nav>
    <div class="container-fluid" >
        <div class="col-md-3 col-ms-3">
            <div class="list-group">
                <a href="dashboard.php" class="list-group-item">
                    <i class="glyphicon glyphicon-dashboard"></i> Dashboard
                    <span class="badge">
                        <span class="glyphicon glyphicon-chevron-right"></span>
                    </span>
                </a>
                <a href="admin.php" class="list-group-item active">
                    <i class="glyphicon glyphicon-user"></i> Students
                    <span class="badge studentNumMenu"></span>
                </a>
                <a href="newsfeed.php" class="list-group-item">
                    <i class="glyphicon glyphicon-bullhorn"></i> News Feed
                    <span class="badge news-count">0</span>
                </a>
                <a href="events.php" class="list-group-item">
                    <i class="glyphicon glyphicon-calendar"></i> Events
                    <span class="badge events-count">0</span>
                </a>
            </div>
        </div>
        <div class="col-md-9 col-ms-9">
            <div class="col-md-12">
                <ul class="breadcrumb">
                    You are in: 
                
                    <li class="active">
                        Students
                    </li>
                    <li>
                        <a href="dashboard.php">Dashboard</a>
                    </li>
                    <li><a href="newsfeed.php">Newsfeed</a></li>
                </ul>
            </div>
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <ul class="list-group mab-panel-list-group">
                            <li class="list-group-item mab-panel-list-group-item">
                                <span class="badge">
                                    Total:
                                    <span class="number_student">2</span>
                                </span>
                               Students
                            </li>
                        </ul>
                        <div class="panel-body">
                            <button class="btn btn-info" data-toggle="modal" data-target="#myform" id="show">Add new</button>
                            <div class="modal fade" id="myform">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                                <span class="glyphicon glyphicon-remove-circle"></span>
                                            </button>
                                            <h3>Student Information</h3>
                                        </div>
                                        <div class="modal-body">
                                            <form name="myform">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <div class="col-md-3">ID Card</div>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" name="id">
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="row mab-marginpadding">
                                                        <div class="col-md-3">First Name</div>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" name="fname">
                                                        </div>
                                                    </div>
                                                    <div class="row mab-marginpadding">
                                                        <div class="col-md-3">Last Name</div>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" name="lname">
                                                        </div>
                                                    </div>
                                                    <div class="row mab-marginpadding">
                                                        <div class="col-md-3">Gender</div>
                                                        <div class="col-md-9">
                                                            <select class="form-control" id="gender">
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mab-marginpadding">
                                                        <div class="col-md-3">Address</div>
                                                        <div class="col-md-9">
                                                            <textarea class="form-control" name="address"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="row mab-marginpadding">
                                                        <div class="col-md-3">Class</div>
                                                        <div class="col-md-9">
                                                            <select class="form-control" id="class">
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mab-marginpadding">
                                                        <div class="col-md-3">Rank</div>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" name="rank">
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button class="btn btn-success" id="save">Save</button>
                                            <button class="btn btn-info" id="update">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-striped table-responsive" id="tblnewsfeed">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>ID Card</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Gender</th>
                                        <th>Address</th>
                                        <th>Class</th>
                                        <th>Rank</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="studentTableBody">
                                    <tr>
                                        <td>1</td>
                                        <td>123456</td>
                                        <td>Pee</td>
                                        <td>Poo</td>
                                        <td>Male</td>
                                        <td>phnom penh</td>
                                        <td>12</td>
                                        <td>1</td>
                                        <td>
                                        
                                          <button class="btn btn-primary btn-xs edit-btn">Edit</button>
                                          <button class="btn btn-default btn-xs delete-btn">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
     <script src="../JS/students.js"></script>
     <script>
     $(document).ready(function() {
        function updateNewsCount() {
            const newsItems = JSON.parse(localStorage.getItem('newsItems')) || [];
            const events = JSON.parse(localStorage.getItem('events')) || [];
            $('.news-count').text(newsItems.length);
            $('.events-count').text(events.length);
        }
        updateNewsCount();
        window.addEventListener('storage', function(event) {
            if (event.key === 'lastNewsUpdate' || event.key === 'events') {
                updateNewsCount();
            }
        });
    });
    </script>
   </body>
</html>


