<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Version Checker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        *{
            font-family:'Inter',sans-serif;
        }

        body{

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            overflow:hidden;

            color:white;

            background:
            radial-gradient(circle at top left,#312e81,#0f172a 35%),
            radial-gradient(circle at bottom right,#1e293b,#020617);
        }

        .bg-circle1{

            position:absolute;

            width:300px;

            height:300px;

            border-radius:50%;

            background:#4f46e5;

            filter:blur(120px);

            top:-100px;

            left:-100px;

            opacity:.4;
        }

        .bg-circle2{

            position:absolute;

            width:280px;

            height:280px;

            border-radius:50%;

            background:#0ea5e9;

            filter:blur(120px);

            right:-100px;

            bottom:-100px;

            opacity:.3;
        }

        .version-card{

            width:650px;

            padding:40px;

            border-radius:28px;

            background:rgba(255,255,255,.06);

            backdrop-filter:blur(20px);

            border:1px solid rgba(255,255,255,.08);

            box-shadow:
            0 20px 60px rgba(0,0,0,.35);

            position:relative;

            z-index:99;
        }

        .title{

            font-size:34px;

            font-weight:800;

            margin-bottom:8px;
        }

        .subtitle{

            color:#94a3b8;

            margin-bottom:35px;
        }

        .version-box{

            padding:25px;

            border-radius:20px;

            background:rgba(255,255,255,.04);

            border:1px solid rgba(255,255,255,.06);

            transition:.4s;
        }

        .version-box:hover{

            transform:translateY(-6px);

            border-color:#6366f1;

            box-shadow:
            0 15px 40px rgba(99,102,241,.25);
        }

        .version-label{

            color:#94a3b8;

            margin-bottom:10px;
        }

        .version-value{

            font-size:28px;

            font-weight:800;
        }

        .status{

            margin-top:30px;

            text-align:center;
        }

        .update-available{

            background:rgba(245,158,11,.15);

            color:#fbbf24;

            padding:16px;

            border-radius:16px;

            font-weight:600;

            border:1px solid rgba(245,158,11,.25);
        }

        .updated{

            background:rgba(34,197,94,.15);

            color:#22c55e;

            padding:16px;

            border-radius:16px;

            font-weight:600;

            border:1px solid rgba(34,197,94,.25);
        }

    </style>

</head>

<body>

<div class="bg-circle1"></div>

<div class="bg-circle2"></div>


<div class="version-card">

    <div class="title">

        Version Checker

    </div>

    <div class="subtitle">

        Monitor current application version and available releases
    </div>


    <div class="row g-4">

        <div class="col-md-6">

            <div class="version-box">

                <div class="version-label">

                    Current Version

                </div>

                <div class="version-value">

                    {{$current}}

                </div>

            </div>

        </div>



        <div class="col-md-6">

            <div class="version-box">

                <div class="version-label">

                    Latest Version

                </div>

                <div class="version-value">

                    {{$latest}}

                </div>

            </div>

        </div>

    </div>



    <div class="status">

        @if($current!=$latest)

            <div class="update-available">

                🚀 New update available. Ready to upgrade.

            </div>

        @else

            <div class="updated">

                ✓ Application already running latest version

            </div>

        @endif

    </div>

</div>

</body>

</html>

