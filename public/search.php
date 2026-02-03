<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h1>Search Students</h1>

        <div class="search-section">
            <h3>Search Criteria</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin: 25px 0;">
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" id="search_student_id" placeholder="e.g., S001" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px;">
                </div>

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" id="search_name" placeholder="e.g., John" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px;">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input type="text" id="search_course" placeholder="e.g., Computer Science" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px;">
                </div>

                <div class="form-group">
                    <label>Year</label>
                    <select id="search_year" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px;">
                        <option value="">All Years</option>
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 25px; display: flex; gap: 15px;">
                <button onclick="searchStudents()" class="btn" style="padding: 10px 20px;">Search</button>
                <button onclick="clearSearch()" class="btn btn-secondary" style="padding: 10px 20px; background: #95a5a6;">Clear</button>
            </div>

           
            <input type="checkbox" id="live_search" checked hidden>
        </div>

        <div id="searchResults" style="margin-top: 30px;">
            <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                <p>Start typing to search students (live search is enabled)</p>
            </div>
        </div>
    </div>
</div>

<script>

function searchStudents() {
    const student_id = search_student_id.value;
    const name = search_name.value;
    const course = search_course.value;
    const year = search_year.value;

    if (!student_id && !name && !course && !year) {
        showEmptyState();
        return;
    }

    document.getElementById('searchResults').innerHTML = `
        <div style="text-align:center;padding:40px;">
            <div style="display:inline-block;padding:20px;background:#f8f9fa;border-radius:10px;">
                <div style="margin-bottom:10px;">🔍 Searching...</div>
                <div style="width:100px;height:4px;background:#e9ecef;border-radius:2px;overflow:hidden;">
                    <div style="width:60%;height:100%;background:#3498db;animation:loading 1.5s infinite;"></div>
                </div>
            </div>
        </div>
    `;

    const formData = new FormData();
    formData.append('student_id', student_id);
    formData.append('name', name);
    formData.append('course', course);
    formData.append('year', year);
    formData.append('ajax', 'true');

    fetch('search_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => document.getElementById('searchResults').innerHTML = data)
    .catch(() => {
        document.getElementById('searchResults').innerHTML = `
            <div class="alert error">Failed to load search results.</div>
        `;
    });
}

function clearSearch() {
    search_student_id.value = '';
    search_name.value = '';
    search_course.value = '';
    search_year.value = '';
    showEmptyState();
}

function showEmptyState() {
    document.getElementById('searchResults').innerHTML = `
        <div style="text-align:center;padding:40px;color:#7f8c8d;">
            <p>Start typing to search students (live search is enabled)</p>
        </div>
    `;
}

let timer;
function liveSearchHandler() {
    clearTimeout(timer);
    timer = setTimeout(searchStudents, 700);
}

['search_student_id','search_name','search_course','search_year']
.forEach(id => document.getElementById(id).addEventListener('input', liveSearchHandler));


const style = document.createElement('style');
style.textContent = `
@keyframes loading {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(200%); }
}
.search-section {
    background:#fff;
    padding:30px;
    border-radius:10px;
    margin-bottom:20px;
    box-shadow:0 2px 15px rgba(0,0,0,0.08);
}
.search-section h3 {
    color:#2c3e50;
    border-bottom:2px solid #f1f1f1;
    padding-bottom:15px;
    margin-bottom: 20px;
}
.alert.error {
    background:#f8d7da;
    color:#721c24;
    padding:15px;
    border-radius:5px;
    margin: 15px 0;
}
.btn {
    display: inline-block;
    padding: 10px 20px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-size: 14px;
}
.btn:hover {
    background: #2980b9;
}
.btn-secondary {
    background: #95a5a6;
}
.btn-secondary:hover {
    background: #7f8c8d;
}
.form-group {
    margin-bottom: 0;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
}
`;
document.head.appendChild(style);
</script>

<?php require_once '../includes/footer.php'; ?>