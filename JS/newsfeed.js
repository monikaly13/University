$(document).ready(function() {
    initializeNewsStorage();
    loadNewsFromStorage();

    $("#saveNews").click(saveNewsItem);
    $("#updateNews").click(updateNewsItem);
    $("#newsTableBody").on("click", ".edit-btn", editNewsItem);
    $("#newsTableBody").on("click", ".delete-btn", deleteNewsItem);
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
    return {
        title: $("#newsTitle").val().trim(),
        description: $("#newsDescription").val().trim()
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
        created: new Date().toLocaleString()
    };
    $(".news-count").text(newsItems.length);
    newsItems.push(newItem);
    saveNewsItems(newsItems);
    loadNewsFromStorage();
    resetNewsForm();
    $("#newsModal").modal("hide");
}

function editNewsItem() {
    const row = $(this).closest("tr");
    const id = row.attr("data-id");
    const newsItem = getNewsItems().find(item => item.id === id);

    if (newsItem) {
        $("#newsTitle").val(newsItem.title);
        $("#newsDescription").val(newsItem.description);
        currentEditId = newsItem.id;
        $("#saveNews").hide();
        $("#updateNews").show();
        $("#newsModal").modal("show");
    }
}

function updateNewsItem() {
    if (!currentEditId) return;

    const newsData = getFormData();
    if (!newsData.title || !newsData.description) {
        alert("Title and description are required!");
        return;
    }

    const newsItems = getNewsItems();
    const index = newsItems.findIndex(item => item.id === currentEditId);

    if (index !== -1) {
        newsItems[index] = {
            ...newsItems[index],
            title: newsData.title,
            description: newsData.description
        };
        saveNewsItems(newsItems);
        loadNewsFromStorage();
        resetNewsForm();
        $("#newsModal").modal("hide");
    }
}

function deleteNewsItem() {
    const row = $(this).closest("tr");
    const id = row.attr("data-id");

    if (confirm("Are you sure you want to delete this news item?")) {
        let newsItems = getNewsItems();
        newsItems = newsItems.filter(item => item.id !== id);
        saveNewsItems(newsItems);
        loadNewsFromStorage();
    }
}

function loadNewsFromStorage() {
    const newsItems = getNewsItems();
    const tbody = $("#newsTableBody");
    tbody.empty();

    newsItems.forEach((item, index) => {
        tbody.append(`
            <tr data-id="${item.id}">
                <td>${index + 1}</td>
                <td>${item.title}</td>
                <td>${item.description}</td>
                <td>${item.created}</td>
                <td>
                    <button class="btn btn-warning btn-xs edit-btn">Edit</button>
                    <button class="btn btn-danger btn-xs delete-btn">Delete</button>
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

