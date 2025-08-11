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
    <title>Events Management</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="../CSS/dashboard.css" />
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
                <a href="newsfeed.php" class="list-group-item">
                    <i class="glyphicon glyphicon-bullhorn"></i> News Feed
                    <span class="badge news-count">0</span>
                </a>
                <a href="events.php" class="list-group-item active">
                    <i class="glyphicon glyphicon-calendar"></i> Events
                    <span class="badge events-count">0</span>
                </a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="col-md-12">
                <ul class="breadcrumb">
                    You are in: 
                    <li class="active">Events</li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="admin.php">Students</a></li>
                    <li><a href="newsfeed.php">Newsfeed</a></li>
                </ul>
            </div>
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <span class="badge">
                                    Total: <span class="events-count">0</span>
                                </span>
                                Events
                            </li>
                        </ul>
                    </div>
                    <div class="panel-body">
                        <button class="btn btn-info" data-toggle="modal" data-target="#eventModal">Add New Event</button>
                        
                        <div class="modal fade" id="eventModal">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Event Information</h4>
                                    </div>
                                    <div class="modal-body">
                                        <form id="eventForm">
                                            <div class="form-group">
                                                <label for="eventTitle">Event Title</label>
                                                <input type="text" class="form-control" id="eventTitle" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="eventDescription">Description</label>
                                                <textarea class="form-control" id="eventDescription" rows="3" required></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="eventDate">Date</label>
                                                <input type="date" class="form-control" id="eventDate" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="eventTime">Time</label>
                                                <input type="text" class="form-control" id="eventTime" placeholder="e.g., 7:00 PM - 8:30 PM" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="eventLocation">Location</label>
                                                <input type="text" class="form-control" id="eventLocation" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="eventCategory">Category</label>
                                                <select class="form-control" id="eventCategory" required>
                                                    <option value="">Select Category</option>
                                                    <option value="academic">Academic</option>
                                                    <option value="sports">Sports</option>
                                                    <option value="cultural">Cultural</option>
                                                    <option value="social">Social</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="eventImage">Image URL</label>
                                                <input type="url" class="form-control" id="eventImage" placeholder="https://example.com/image.jpg">
                                                <div id="imagePreview" style="margin-top: 10px;"></div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-success" id="saveEvent">Save</button>
                                        <button type="button" class="btn btn-info" id="updateEvent" style="display:none;">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Location</th>
                                    <th>Category</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="eventTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script>
    $(document).ready(function() {
        console.log("Events page loaded successfully");
        
        // Initialize events storage
        initializeEventsStorage();
        loadEventsFromStorage();
        
        // Event handlers
        $("#saveEvent").click(saveEventItem);
        $("#updateEvent").click(updateEventItem);
        $("#eventTableBody").on("click", ".edit-event-btn", editEventItem);
        $("#eventTableBody").on("click", ".delete-event-btn", deleteEventItem);
        
        // Image preview
        $("#eventImage").on("input", function() {
            const imageUrl = $(this).val();
            if (imageUrl) {
                $("#imagePreview").html(`<img src="${imageUrl}" class="event-image-preview" onerror="this.style.display='none'">`);
            } else {
                $("#imagePreview").empty();
            }
        });
        
        // Update counts
        updateEventCount();
        updateNewsCount();
    });

    let currentEditEventId = null;

    function initializeEventsStorage() {
        if (!localStorage.getItem('events')) {
            const sampleEvents = [
                {
                    id: Date.now().toString(),
                    title: "Academic Excellence Webinar",
                    description: "How to prepare yourself for Graduate Studies",
                    date: "2025-08-07",
                    time: "7:00 PM - 8:30 PM",
                    location: "Virtual - Zoom",
                    category: "academic",
                    image: ""
                },
                {
                    id: (Date.now() + 1).toString(),
                    title: "Inter-University Football Championship",
                    description: "Cheer for our university team in the annual championship",
                    date: "2025-08-04",
                    time: "6:00 PM - 8:00 PM",
                    location: "University Sports Complex",
                    category: "sports",
                    image: ""
                }
            ];
            localStorage.setItem('events', JSON.stringify(sampleEvents));
        }
    }

    function getEvents() {
        return JSON.parse(localStorage.getItem('events')) || [];
    }

    function saveEvents(events) {
        localStorage.setItem('events', JSON.stringify(events));
    }

    function getEventFormData() {
        return {
            title: $("#eventTitle").val().trim(),
            description: $("#eventDescription").val().trim(),
            date: $("#eventDate").val(),
            time: $("#eventTime").val().trim(),
            location: $("#eventLocation").val().trim(),
            category: $("#eventCategory").val(),
            image: $("#eventImage").val().trim()
        };
    }

    function resetEventForm() {
        $("#eventForm")[0].reset();
        $("#imagePreview").empty();
        $("#saveEvent").show();
        $("#updateEvent").hide();
        currentEditEventId = null;
    }

    function saveEventItem() {
        const eventData = getEventFormData();
        
        // Validation
        if (!eventData.title || !eventData.description || !eventData.date || !eventData.time || !eventData.location || !eventData.category) {
            alert("All fields are required except Image URL!");
            return;
        }

        const events = getEvents();
        const newEvent = {
            id: Date.now().toString(),
            ...eventData
        };
        
        events.push(newEvent);
        saveEvents(events);
        loadEventsFromStorage();
        resetEventForm();
        $("#eventModal").modal("hide");
        updateEventCount();
    }

    function editEventItem() {
        const index = $(this).data("id");
        const events = getEvents();
        const event = events[index];

        if (event) {
            $("#eventTitle").val(event.title);
            $("#eventDescription").val(event.description);
            $("#eventDate").val(event.date);
            $("#eventTime").val(event.time);
            $("#eventLocation").val(event.location);
            $("#eventCategory").val(event.category);
            $("#eventImage").val(event.image);
            
            // Show image preview
            if (event.image) {
                $("#imagePreview").html(`<img src="${event.image}" class="event-image-preview" onerror="this.style.display='none'">`);
            } else {
                $("#imagePreview").empty();
            }
            
            currentEditEventId = index;
            $("#saveEvent").hide();
            $("#updateEvent").show();
            $("#eventModal").modal("show");
        }
    }

    function updateEventItem() {
        if (currentEditEventId === null) return;

        const eventData = getEventFormData();
        
        // Validation
        if (!eventData.title || !eventData.description || !eventData.date || !eventData.time || !eventData.location || !eventData.category) {
            alert("All fields are required except Image URL!");
            return;
        }

        const events = getEvents();
        if (events[currentEditEventId]) {
            events[currentEditEventId] = {
                ...events[currentEditEventId],
                ...eventData
            };
            saveEvents(events);
            loadEventsFromStorage();
            resetEventForm();
            $("#eventModal").modal("hide");
            updateEventCount();
        }
    }

    function deleteEventItem() {
        const index = $(this).data("id");

        if (confirm("Are you sure you want to delete this event?")) {
            let events = getEvents();
            events.splice(index, 1);
            saveEvents(events);
            loadEventsFromStorage();
            updateEventCount();
        }
    }

    function loadEventsFromStorage() {
        const events = getEvents();
        const tbody = $("#eventTableBody");
        tbody.empty();

        events.forEach((event, index) => {
            // Ensure proper date formatting
            let displayDate = event.date;
            if (event.date) {
                try {
                    const date = new Date(event.date);
                    if (!isNaN(date.getTime())) {
                        displayDate = date.toLocaleDateString();
                    }
                } catch (e) {
                    displayDate = event.date;
                }
            }

            const imageCell = event.image ? 
                `<img src="${event.image}" class="event-image-preview" onerror="this.style.display='none'">` : 
                '<span class="text-muted">No image</span>';

            tbody.append(`
                <tr data-id="${event.id}">
                    <td>${index + 1}</td>
                    <td>${imageCell}</td>
                    <td>${event.title || 'Untitled'}</td>
                    <td>${event.description || 'No description'}</td>
                    <td>${displayDate}</td>
                    <td>${event.time || 'TBD'}</td>
                    <td>${event.location || 'TBD'}</td>
                    <td><span class="label label-primary">${event.category || 'other'}</span></td>
                    <td>
                        <button class="btn btn-warning btn-xs edit-event-btn" data-id="${index}">Edit</button>
                        <button class="btn btn-danger btn-xs delete-event-btn" data-id="${index}">Delete</button>
                    </td>
                </tr>
            `);
        });

        updateEventCount();
    }

    function updateEventCount() {
        const events = getEvents();
        $(".events-count").text(events.length);
    }

    function updateNewsCount() {
        const newsItems = JSON.parse(localStorage.getItem("newsItems")) || [];
        $(".news-count").text(newsItems.length);
    }

    // Listen for updates from other tabs
    window.addEventListener('storage', function(event) {
        if (event.key === 'events') {
            loadEventsFromStorage();
        }
        if (event.key === 'lastNewsUpdate') {
            updateNewsCount();
        }
    });
    </script>
</body>
</html>
