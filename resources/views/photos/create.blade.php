<!DOCTYPE html>
<html>
<head>
    <title>Upload Photo - PLMun Archives</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
            margin: 0;
        }

        /* --- Navigation Bar Styles --- */
        nav {
            background: #0d1f36;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .nav-links a {
            color: #e0e6ed;
            text-decoration: none;
            font-size: 0.95rem;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #142d4e;
            color: white;
        }

        .nav-links .nav-btn {
            background: #2b5894;
            color: white;
            font-weight: bold;
        }

        .nav-links .nav-btn:hover {
            background: #3a72bd;
        }
        /* ----------------------------- */

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 30px 35px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .form-card h1 {
            margin: 0 0 8px 0;
            font-size: 1.6rem;
            color: #142d4e;
        }

        .form-subtitle {
            margin: 0 0 25px 0;
            color: #666;
            font-size: 0.92rem;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 0.9rem;
            color: #142d4e;
            margin-bottom: 6px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccd4de;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 0.95rem;
            color: #222;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #2b5894;
            box-shadow: 0 0 0 3px rgba(43, 88, 148, 0.15);
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .file-box {
            border: 2px dashed #b8c4d4;
            background: #f9fbfe;
            padding: 16px;
            border-radius: 8px;
            text-align: center;
        }

        input[type="file"] {
            font-size: 0.9rem;
            max-width: 100%;
        }

        .file-hint {
            display: block;
            margin-top: 6px;
            font-size: 0.8rem;
            color: #6c7a89;
        }

        #preview-container {
            display: none;
            margin-top: 14px;
        }

        #preview-image {
            max-width: 100%;
            max-height: 220px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #eee;
        }

        .btn-submit {
            background: #142d4e;
            color: white;
            padding: 11px 22px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.25s;
        }

        .btn-submit:hover {
            background: #2b5894;
        }

        .back-link {
            color: #142d4e;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 550px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 22px 20px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ url('/') }}" class="nav-brand">PLMun Archives</a>
    <ul class="nav-links">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><a href="{{ route('photos.index') }}">Gallery</a></li>
        <li><a href="#">Events</a></li>
        <li><a href="#">School Years</a></li>
        <li><a href="{{ route('photos.create') }}" class="nav-btn active">+ Upload Photo</a></li>
    </ul>
</nav>

<div class="container">
    <div class="form-card">
        <h1>Upload School Photograph</h1>
        <p class="form-subtitle">Add a new photograph to the PLMun school archives.</p>

        <form action="{{ route('photos.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="title">Photo Title</label>
                <input id="title" type="text" name="title" placeholder="e.g., Foundation Day Opening Ceremony" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Write a short description of the photograph..."></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="event">Event</label>
                    <input id="event" type="text" name="event" placeholder="e.g., Foundation Day" required>
                </div>

                <div class="form-group">
                    <label for="school_year">School Year</label>
                    <input id="school_year" type="text" name="school_year" placeholder="e.g., 2025-2026" required>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Select Photo</label>
                <div class="file-box">
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png" required>
                    <span class="file-hint">Accepted formats: JPG, JPEG, PNG</span>

                    <div id="preview-container">
                        <img id="preview-image" src="#" alt="Selected photo preview">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('photos.index') }}" class="back-link">&larr; Back to Gallery</a>
                <button type="submit" class="btn-submit">Upload Photo</button>
            </div>

        </form>
    </div>
</div>

<script>
    const imageInput = document.getElementById('image');
    const previewContainer = document.getElementById('preview-container');
    const previewImage = document.getElementById('preview-image');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            previewImage.src = '#';
            previewContainer.style.display = 'none';
        }
    });
</script>

</body>
</html>