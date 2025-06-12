<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Image Gallery</title>
    <style>
        :root {
            --primary: #1e90ff;
            --accent: #f39c12;
            --danger: #e74c3c;
            --bg-light: #f9f9f9;
            --bg-dark: #1a1a1a;
            --text-dark: #333;
            --text-light: #eee;
            --card-shadow: rgba(0, 0, 0, 0.1);
            --card-bg: white;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-image: url("{{ asset('images/images1.jpg') }}");
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            background-color: var(--bg-light);
            color: var(--text-dark);
            transition: background 0.4s, color 0.4s;
        }

        body.dark {
            --bg-light: #1a1a1a;
            --text-dark: #eee;
            --card-bg: #222;
            --card-shadow: rgba(255, 255, 255, 0.05);
        }

        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 48px;
            height: 48px;
            background: var(--card-bg);
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
            cursor: pointer;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.4s;
        }

        .theme-toggle .icon {
            position: relative;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #f1c40f;
            box-shadow: 0 0 0 0 #f1c40f;
            transition: all 0.4s ease;
        }

        body.dark .theme-toggle .icon {
            background: #ecf0f1;
            box-shadow: -5px -5px 0 0 #2c3e50 inset;
            transform: rotate(180deg);
        }
         .logo {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 30px;
    color: var(--primary);
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.logo .icon {
    margin-right: 10px;
    font-size: 36px;
}
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-create {
            background-color: var(--primary);
            margin-bottom: 20px;
            display: inline-block;
            margin-left: 508px
        }
        .btn-create:hover{
            background-color:red;
        }
        .btn-edit {
            background-color: var(--accent);
        }

        .btn-delete {
            background-color: var(--danger);
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-radius: 10px;
            box-shadow: 0 2px 10px var(--card-shadow);
            overflow: hidden;
            background: var(--card-bg);
        }

        .image-container {
            position: relative;
        }

        .image-container img {
            width: 100%;
            display: block;
        }

        .caption {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            text-align: center;
            opacity: 0;
            transition: 0.3s;
        }

        .image-container:hover .caption {
            opacity: 1;
        }

        .card-buttons {
            display: flex;
            justify-content: space-around;
            padding: 10px;
            margin-top: auto;
            background: #f4f4f4;
        }

        .lightbox {
            display: none;
            position: fixed;
            z-index: 1000;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.9);
            align-items: center;
            justify-content: center;
        }

        .lightbox:target {
            display: flex;
        }

        .lightbox img {
            max-width: 90%;
            max-height: 80%;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }

        .lightbox .close {
            position: absolute;
            top: 20px;
            right: 200px;
            font-size: 40px;
            color: white;
            text-decoration: none;
        }
        .lightbox .close:hover{
            color:red;
        }
        .lightbox .nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 60px;
            color: white;
            text-decoration: none;
            padding: 10px;
            opacity: 0.5;
            transition: 0.3s;
        }

        .lightbox .nav:hover {
            opacity: 1;
        }

        .lightbox .left {
            left: 20px;
        }

        .lightbox .right {
            right: 20px;
        }

        @media (max-width: 360px) {
    h1 {
        font-size: 22px;
    }

    .btn {
        padding: 8px 10px;
        font-size: 14px;
    }
     .btn-create {
            padding: 8px 10px;
        font-size: 14px;
        }

    .caption {
        font-size: 14px;
    }

    .card-buttons {
        flex-direction: column;
        gap: 10px;
    }

    .theme-toggle {
        width: 40px;
        height: 40px;
    }

    .theme-toggle .icon {
        width: 20px;
        height: 20px;
    }
}

    </style>
</head>
<body>
    <div class="logo">
    <img src="{{ asset('images/11.png') }}" alt="PixelVault" style="height: 60px; margin-right: 10px;">
    <span class="title">PixelVault</span>
</div>
</div>
    <button id="toggle-theme" class="theme-toggle" aria-label="Toggle theme">
        <span class="icon" id="theme-icon"></span>
    </button>

    <div class="page-content">
        <!-- <h1>Image Gallery</h1> -->

        <a href="{{ route('images.create') }}" class="btn btn-create">+ Add New Image</a>

        <div class="gallery">
            @foreach ($images as $index => $image)
                @php
                    $prev = $index > 0 ? $images[$index - 1]->id : $images[count($images) - 1]->id;
                    $next = $index < count($images) - 1 ? $images[$index + 1]->id : $images[0]->id;
                @endphp

                <div class="card">
                    <div class="image-container">
                        <a href="#img-{{ $image->id }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->title }}">
                        </a>
                        <div class="caption">{{ $image->title }}</div>
                    </div>
                    <div class="card-buttons">
                        <a href="{{ route('images.edit', $image->id) }}" class="btn btn-edit">Edit</a>
                        <a href="{{ route('images.destroy', $image->id) }}" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                </div>

                <!-- Lightbox -->
                <div class="lightbox" id="img-{{ $image->id }}">
                    <a href="#" class="close">×</a>
                    <a href="#img-{{ $prev }}" class="nav left">❮</a>
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->title }}">
                    <a href="#img-{{ $next }}" class="nav right">❯</a>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        const btn = document.getElementById('toggle-theme');
        btn.addEventListener('click', () => {
            document.body.classList.toggle('dark');
        });

        document.addEventListener('keydown', function (e) {
            const active = document.querySelector('.lightbox:target');
            if (!active) return;

            const links = [...document.querySelectorAll('.lightbox')];
            const ids = links.map(el => el.id);
            const currentIndex = ids.indexOf(active.id);
            let nextIndex;

            if (e.key === 'ArrowRight') {
                nextIndex = (currentIndex + 1) % links.length;
                window.location.hash = 'img-' + ids[nextIndex].split('-')[1];
            } else if (e.key === 'ArrowLeft') {
                nextIndex = (currentIndex - 1 + links.length) % links.length;
                window.location.hash = 'img-' + ids[nextIndex].split('-')[1];
            } else if (e.key === 'Escape') {
                window.location.hash = '';
            }
        });
    </script>
</body>
</html>
