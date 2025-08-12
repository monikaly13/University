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
    <title>News Feed</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="../CSS/dashboard.css">
</head>
<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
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
                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown">
                            <span class="glyphicon glyphicon-user"></span>
                            <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                            <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="dashboard.php" target="_blank">View site</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="col-md-3">
            <div class="list-group">
                <a href="dashboard.php" class="list-group-item">
                    <i class="glyphicon glyphicon-dashboard"></i> Dashboard
                </a>
                <a href="admin.php" class="list-group-item">
                    <i class="glyphicon glyphicon-user"></i> Students
                </a>
                <a href="newsfeed.php" class="list-group-item active">
                    <i class="glyphicon glyphicon-bullhorn"></i> News Feed
                    <span class="badge news-count">0</span>
                </a>
                <a href="events.php" class="list-group-item">
                    <i class="glyphicon glyphicon-calendar"></i> Events
                    <span class="badge events-count">0</span>
                </a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="col-md-12">
                <ul class="breadcrumb">
                    You are in: 
                    <li class="active">News Feed</li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="admin.php">Students</a></li>
                </ul>
            </div>
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <span class="badge">
                                    Total: <span class="news-count">0</span>
                                </span>
                                News Items
                            </li>
                        </ul>
                    </div>
                    <div class="panel-body">
                        <button class="btn btn-info" data-toggle="modal" data-target="#newsModal">Add New</button>
                        
                        <div class="modal fade" id="newsModal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">News Item</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form id="newsForm">
                                            <div class="form-group">
                                                <label for="newsTitle">Title</label>
                                                <input type="text" class="form-control" id="newsTitle" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="newsDescription">Description</label>
                                                <textarea class="form-control" id="newsDescription" rows="3" required></textarea>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-success" id="saveNews">Save</button>
                                        <button type="button" class="btn btn-info" id="updateNews" style="display:none;">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="newsTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="../JS/newsfeed.js"></script>
    <script>
    $(document).ready(function() {
        function loadDashboardData() {
            const newsItems = JSON.parse(localStorage.getItem('newsItems')) || [];
            const events = JSON.parse(localStorage.getItem('events')) || [];
            const newsTbody = $(".panel-body .table tbody").eq(1);
            newsTbody.empty();
            newsItems.slice(0, 2).forEach((item, index) => {
                newsTbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.title}</td>
                        <td>${item.description}</td>
                    </tr>
                `);
            });
            $(".news-count").text(newsItems.length);
            $(".events-count").text(events.length);
        }
        loadDashboardData();
        window.addEventListener('storage', function(event) {
            if (event.key === 'lastUpdate' || event.key === 'lastNewsUpdate' || event.key === 'events') {
                loadDashboardData();
            }
        });
    });
    </script>
</body>
</html>


