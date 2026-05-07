<meta name="google-site-verification" content="lDlDCszPoEdM9pIXsUGgVFFuV5l39QIPy1jd2jVU1Po" />
<meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')" />

<title>@yield('title', 'CloudFrame')</title>
<meta name="description" content="@yield('meta_description', 'The Cure for COBOL COBOL to Java. In place or to the Cloud. Ready to Find Out More? REQUEST A DEMO Request a Demo Simplify your IT environment, unlock hidden business potential, and maintain agility in the digital age. With CloudFrame, you are in control! https://www.youtube.com/watch?v=3a9WcQir958 Telecom Saves $4m a Year by reducing MIPS usage')" />

<meta property="og:type" content="article" />
<meta property="og:locale" content="en_US" />
<meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'CloudFrame')))" />
<meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', 'The Cure for COBOL COBOL to Java. In place or to the Cloud. Ready to Find Out More? REQUEST A DEMO Request a Demo Simplify your IT environment, unlock hidden business potential, and maintain agility in the digital age. With CloudFrame, you are in control! https://www.youtube.com/watch?v=3a9WcQir958 Telecom Saves $4m a Year by reducing MIPS usage')))" />
<meta property="og:image" content="@yield('og_image', 'https://CloudFrame.com/website/cf_og_image.png')" />
<meta property="og:image:alt" content="@yield('og_image_alt', 'CloudFrame')" />
<meta property="og:url" content="@yield('canonical', url()->current())" />
<meta property="og:site_name" content="CloudFrame" />

<meta name="twitter:title" content="@yield('twitter_title', trim($__env->yieldContent('title', 'CloudFrame')))" />
<meta name="twitter:description" content="@yield('twitter_description', trim($__env->yieldContent('meta_description', 'The Cure for COBOL COBOL to Java. In place or to the Cloud. Ready to Find Out More? REQUEST A DEMO Request a Demo Simplify your IT environment, unlock hidden business potential, and maintain agility in the digital age. With CloudFrame, you are in control! https://www.youtube.com/watch?v=3a9WcQir958 Telecom Saves $4m a Year by reducing MIPS usage')))" />
<meta name="twitter:image" content="@yield('twitter_image', 'https://CloudFrame.com/website/assets/cf_og_image.png')" />
<meta name="twitter:image:alt" content="@yield('twitter_image_alt', 'CloudFrame')" />
<meta name="twitter:domain" content="CloudFrame.com" />

<link rel="canonical" href="@yield('canonical', url()->current())" />

@yield('schema')
