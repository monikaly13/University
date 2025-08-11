$(document).ready(function() {
    initializeNewsStorage();
    loadNewsFromStorage();

    $("#saveNews").click(saveNewsItem);
    $("#updateNews").click(updateNewsItem);
    // Fix: Change selectors to match the button classes in HTML
    $("#newsTableBody").on("click", ".edit-news-btn", editNewsItem);
    $("#newsTableBody").on("click", ".delete-news-btn", deleteNewsItem);
});

let currentEditId = null;

function initializeNewsStorage() {
    if (!localStorage.getItem('newsItems')) {
        const sampleNews = [
            {
                id: Date.now().toString(),
                title: "Happy Birthday University 16/03/2025",
                description: "Celebrating our university's anniversary",
                created: new Date().toLocaleString()
            },
            {
                id: (Date.now() + 1).toString(),
                title: "Grade report out on: 12/08/2025",
                description: "Final grades will be released",
                created: new Date().toLocaleString()
            }
        ];
        localStorage.setItem('newsItems', JSON.stringify(sampleNews));
        updateLastModified();
    }
}

function getNewsItems() {
    return JSON.parse(localStorage.getItem('newsItems')) || [];
}

function saveNewsItems(newsItems) {
    localStorage.setItem('newsItems', JSON.stringify(newsItems));
    updateLastModified();
}

function updateLastModified() {
    localStorage.setItem('lastNewsUpdate', Date.now());
}

function getFormData() {
    const desc = $("#newsDescription").val().trim();
    return {
        title: $("#newsTitle").val().trim(),
        description: desc,
        content: desc,
        date: $("#newsDate").val()
    };
}

function resetNewsForm() {
    $("#newsForm")[0].reset();
    $("#saveNews").show();
    $("#updateNews").hide();
    currentEditId = null;
}

function saveNewsItem() {
    const newsData = getFormData();
    if (!newsData.title || !newsData.description) {
        alert("Title and description are required!");
        return;
    }

    const newsItems = getNewsItems();
    const newItem = {
        id: Date.now().toString(),
        title: newsData.title,
        description: newsData.description,
        content: newsData.content,
        date: newsData.date,
        created: new Date().toLocaleString()
    };
    newsItems.push(newItem);
    saveNewsItems(newsItems);
    loadNewsFromStorage();
    resetNewsForm();
    $("#newsModal").modal("hide");
}

function editNewsItem() {
    const row = $(this).closest("tr");
    const index = $(this).data("id");
    const newsItems = getNewsItems();
    const newsItem = newsItems[index];

    if (newsItem) {
        $("#newsTitle").val(newsItem.title);
        $("#newsDescription").val(newsItem.description || newsItem.content || "");
        $("#newsDate").val(newsItem.date || "");
        currentEditId = index;
        $("#saveNews").hide();
        $("#updateNews").show();
        $("#newsModal").modal("show");
    }
}

function updateNewsItem() {
    if (currentEditId === null) return;

    const newsData = getFormData();
    if (!newsData.title || !newsData.description) {
        alert("Title and description are required!");
        return;
    }

    const newsItems = getNewsItems();
    if (newsItems[currentEditId]) {
        newsItems[currentEditId] = {
            ...newsItems[currentEditId],
            title: newsData.title,
            description: newsData.description,
            content: newsData.content,
            date: newsData.date,
            created: newsItems[currentEditId].created || new Date().toLocaleString()
        };
        saveNewsItems(newsItems);
        loadNewsFromStorage();
        resetNewsForm();
        $("#newsModal").modal("hide");
    }
}

function deleteNewsItem() {
    const row = $(this).closest("tr");
    const index = $(this).data("id");

    if (confirm("Are you sure you want to delete this news item?")) {
        let newsItems = getNewsItems();
        newsItems.splice(index, 1); // Remove item at index
        saveNewsItems(newsItems);
        loadNewsFromStorage();
    }
}

function loadNewsFromStorage() {
    const newsItems = getNewsItems();
    const tbody = $("#newsTableBody");
    tbody.empty();

    newsItems.forEach((item, index) => {
        // Use the admin-input date if available, otherwise fallback to created
        let displayDate = item.date;
        if (item.date) {
            try {
                const date = new Date(item.date);
                if (!isNaN(date.getTime())) {
                    displayDate = date.toLocaleDateString();
                }
            } catch (e) {
                displayDate = item.date;
            }
        } else if (item.created) {
            try {
                const date = new Date(item.created);
                if (!isNaN(date.getTime())) {
                    displayDate = date.toLocaleString();
                }
            } catch (e) {
                displayDate = item.created;
            }
        } else {
            displayDate = new Date().toLocaleString();
        }

        tbody.append(`
            <tr data-id="${item.id}">
                <td>${index + 1}</td>
                <td>${item.title || 'Untitled'}</td>
                <td>${item.description || 'No description'}</td>
                <td>${displayDate}</td>
                <td>
                    <button class="btn btn-warning btn-xs edit-news-btn" data-id="${index}">Edit</button>
                    <button class="btn btn-danger btn-xs delete-news-btn" data-id="${index}">Delete</button>
                </td>
            </tr>
        `);
    });

    $(".news-count").text(newsItems.length);
}

// Listen for updates from other tabs
window.addEventListener('storage', function(event) {
    if (event.key === 'lastNewsUpdate') {
        loadNewsFromStorage();
    }
});

