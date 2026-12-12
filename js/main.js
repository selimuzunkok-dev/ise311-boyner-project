// js/main.js: the JavaScript of the site, loaded at the end of every page.
// Each part only runs on the page that has its elements.

// 1. Login (index.php): do not send the form when a field is empty
function checkLogin(event) {
    var usernameField = document.getElementById('usernameField');
    var passwordField = document.getElementById('passwordField');

    // The class field-error turns the field red and shows its message (see css/style.css)
    if (document.getElementById('username').value == '') {
        usernameField.classList.add('field-error');
        event.preventDefault();
    } else {
        usernameField.classList.remove('field-error');
    }

    if (document.getElementById('password').value == '') {
        passwordField.classList.add('field-error');
        event.preventDefault();
    } else {
        passwordField.classList.remove('field-error');
    }
}

var loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', checkLogin);
}

// 2. Filters (products.php): send the form when a checkbox or the sort list changes
function sendFilters(event) {
    if (event.target.type == 'checkbox' || event.target.name == 'sort') {
        document.getElementById('filterForm').submit();
    }
}

var filterForm = document.getElementById('filterForm');
if (filterForm) {
    filterForm.addEventListener('change', sendFilters);
}

// 3. Gallery (shopping.php): a click on a small photo shows it as the large photo
function showPhoto() {
    document.getElementById('mainImage').src = this.src;
}

var thumbs = document.querySelectorAll('.shop-thumb');
for (var i = 0; i < thumbs.length; i++) {
    thumbs[i].addEventListener('click', showPhoto);
}

// 4. Basket (summary.php): ask before a line is deleted
function confirmDelete(event) {
    if (!confirm('Bu ürünü sepetinden çıkarmak istediğine emin misin?')) {
        event.preventDefault();
    }
}

var deleteForms = document.querySelectorAll('.delete-form');
for (var j = 0; j < deleteForms.length; j++) {
    deleteForms[j].addEventListener('submit', confirmDelete);
}
