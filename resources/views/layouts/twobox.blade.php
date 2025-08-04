

 
  <style>
    body {
      background: #f0f2f5 url("https://www.transparenttextures.com/patterns/concrete-wall.png");
      font-family: 'Titillium Web', sans-serif;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    .media-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 15px;
    }

    .media-box {
      width: 100%;
      max-width: 1700px;
      height: 80vh;
      background-color: #fff;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
      border-radius: 20px;
      overflow: hidden;
      display: flex;
      flex-direction: row;
    }

    .media-box .column {
      flex: 1;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .media-box img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
      transition: transform 0.3s ease-in-out;
      will-change: transform;
      image-rendering: auto;
      backface-visibility: hidden;
      perspective: 1000;
      -webkit-transform: translateZ(0);
    }

    .media-box img:hover {
      transform: scale(1.02);
    }

    @media (max-width: 992px) {
      .media-box {
        flex-direction: column;
        height: auto;
      }

      .media-box .column {
        height: 33.33vh;
      }
    }
  </style>
</head>
<body>

<div class="container-fluid media-container">
  <div class="media-box">

    <!-- Column 1: Image -->
    <div class="column">
      <img
        src="{{ asset('images/6.jpg') }}"
        alt="Construction Image 1"
        loading="eager"
        decoding="async"
        fetchpriority="high"
      >
    </div>

    <!-- Column 2: Image -->
    <div class="column">
      <img
        src="{{ asset('images/2.jpg') }}"
        alt="Construction Image 2"
        loading="lazy"
        decoding="async"
      >
    </div>

    <!-- Column 3: Image -->
    <div class="column">
      <img
        src="{{ asset('images/3.jpg') }}"
        alt="Construction Image 3"
        loading="lazy"
        decoding="async"
      >
    </div>

  </div>
</div>


