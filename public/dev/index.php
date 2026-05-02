<?php
// Dynamically include the main content based on the requested page
$page = isset($_GET['page']) ? $_GET['page'] : 'home'; // Default to 'home' if no page is specified
if (isset($_GET['page']) && $page == 'home.html') {
    $page = 'home';
}
$pageFile = './pages/' . $page . '.php';
$content = "";
if (file_exists($pageFile)) {
    $content = file_get_contents($pageFile);
} else {
    $content = "<p>Page not found!</p>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudFrame</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <?php if($page=="contactUs"): ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <?php endif; ?>
    <style>
        .custom-list-marker {
            list-style-image: url('./assets/right-arrow.png');
        }

        @layer base {
            .max-w-8xl {
                max-width: 1440px;
            }
        }

        @keyframes marquee-linear {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-100%);
            }
        }

        .animate-marquee-linear {
            animation: marquee-linear 12s linear infinite;
        }

        .curve {
            height: 100px;
            border: solid 1px red;
            border-color: red;
        }

        .curve-up {
            width: 100%;
            border-radius: 100%/8rem 100% 0 0;
        }

        .curve-down {
            width: 100%;
            border-radius: 0 0 100% 100%/8rem;
        }
        /* @media (width >= 48rem){

        } */
    </style>

    <?php include "./components/headjs.php"; ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            let state= menu.classList.toggle('hidden');
            document.getElementById('menuIcon').classList.toggle('hidden');
            document.getElementById('close').classList.toggle('hidden');
        }

        function toggleAccordion(contentId, iconId) {
            let content = document.getElementById(contentId);
            let icon = document.getElementById(iconId);
            if (content.classList.contains("max-h-0")) {
                content.classList.remove("max-h-0");
                content.classList.add("max-h-[500px]");
                icon.textContent = "-";
            } else {
                content.classList.add("max-h-0");
                content.classList.remove("max-h-[500px]");
                icon.textContent = "+";
            }
        }
    </script>
</head>

<body>
    <?php
    switch ($page) {
        case "home":
            $color = "text-gray-200";
            break;
        case "about":
            $color = "text-gray-200";
            break;
        case "codenavigator":
            $color = "text-gray-200";
            break;
        case "team":
            $color = "text-gray-200";
            break;
        case "partner":
            $color = "text-black-600";
            break;
        case "articles":
            $color = "text-black-600";
            break;
        case "innovation":
            $color = "text-black-600";
            break;
        case "readmore1":
            $color = "text-black-600";
            break;
        case "readmore2":
            $color = "text-black-600";
            break;
        case "readmore3":
            $color = "text-black-600";
            break;
        case "readmore4":
            $color = "text-black-600";
            break;
        default:
            $color = "text-gray-200";
            break;
    }
    include "./components/header.php";
    echo $content;
    include "./components/footer.php";
    
    if($page=="contactUs"){
        include "./components/footjs.php";
    }
    ?>
</body>

</html>