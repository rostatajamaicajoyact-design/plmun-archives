
<!DOCTYPE html>
<html>
<head>
    <title>Edit Photo - PLMun Archives</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9eef5;
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 550px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #ccc;
        }

        h2 {
            color: #142d4e;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 100px;
        }

        .preview {
            width: 100%;
            max-height: 250px;
            object-fit: contain;
            margin-top: 10px;
            border-radius: 8px;
        }

        button {
            background: #142d4e;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #142d4e;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit School Photograph</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('photos.update', $photo->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Photo Title</label>
        <input type="text"
               name="title"
               value="{{ old('title', $photo->title) }}"
               required>

        <label>Description</label>
        <textarea name="description">{{ old('description', $photo->description) }}</textarea>

        <label>Event</label>
        <input type="text"
               name="event"
               value="{{ old('event', $photo->event) }}"
               required>

        <label>School Year</label>
        <input type="text"
               name="school_year"
               value="{{ old('school_year', $photo->school_year) }}"
               required>

        <label>Current Photo</label>

        <img
            src="{{ asset('storage/' . $photo->image) }}"
            class="preview"
            alt="Current Photo">

        <label>Choose New Photo (Optional)</label>

        <input type="file"
               name="image"
               accept=".jpg,.jpeg,.png">

        <button type="submit">
            UPDATE PHOTO
        </button>

    </form>

    <a href="{{ route('photos.index') }}" class="back">
        Back to Gallery
    </a>

</div>

</body>
</html>
