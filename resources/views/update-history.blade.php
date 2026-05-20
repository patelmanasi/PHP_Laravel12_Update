<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top left, #312e81, #0f172a 35%),
                radial-gradient(circle at bottom right, #1e293b, #020617);

            min-height: 100vh;
            color: #fff;
            padding: 40px;
        }

        .page-title {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .sub-title {
            color: #94a3b8;
            margin-bottom: 40px;
        }

        .dashboard-card {

            background: rgba(255, 255, 255, .05);

            border: 1px solid rgba(255, 255, 255, .08);

            backdrop-filter: blur(18px);

            border-radius: 22px;

            padding: 28px;

            transition: .4s;

            overflow: hidden;

            position: relative;
        }

        .dashboard-card:hover {

            transform: translateY(-8px);

            border-color: #6366f1;

            box-shadow:
                0 20px 50px rgba(99, 102, 241, .25);
        }

        .dashboard-card::before {

            content: '';

            position: absolute;

            width: 180px;

            height: 180px;

            background: rgba(99, 102, 241, .08);

            border-radius: 50%;

            top: -90px;

            right: -90px;
        }

        .card-label {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .card-value {
            font-size: 36px;
            font-weight: 800;
        }

        .history-card {

            margin-top: 30px;

            background: rgba(255, 255, 255, .04);

            border: 1px solid rgba(255, 255, 255, .08);

            border-radius: 24px;

            backdrop-filter: blur(18px);

            padding: 25px;
        }

        .history-title {

            font-size: 24px;

            font-weight: 700;

            margin-bottom: 25px;
        }

        table {
            color: white !important;
        }

        thead {

            background: rgba(255, 255, 255, .05);
        }

        thead th {

            border: none !important;

            color: #cbd5e1;

            padding: 18px !important;
        }

        tbody tr {

            transition: .3s;
        }

        tbody tr:hover {

            background: rgba(99, 102, 241, .08);
        }

        tbody td {

            border-color: rgba(255, 255, 255, .05) !important;

            padding: 18px !important;
        }

        .success-badge {

            background: #16a34a;

            padding: 8px 14px;

            border-radius: 30px;

            font-size: 13px;
        }

        .failed-badge {

            background: #dc2626;

            padding: 8px 14px;

            border-radius: 30px;

            font-size: 13px;
        }

        .table-responsive {
            overflow: hidden;
            border-radius: 18px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="mb-5">

            <div class="page-title">
                Update Analytics Dashboard
            </div>

            <div class="sub-title">
                Monitor application versions, update activity and deployment status
            </div>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="dashboard-card">

                    <div class="card-label">
                        Total Updates
                    </div>

                    <div class="card-value">
                        {{$total}}
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="dashboard-card">

                    <div class="card-label">
                        Successful Updates
                    </div>

                    <div class="card-value">
                        {{$success}}
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="dashboard-card">

                    <div class="card-label">
                        Failed Updates
                    </div>

                    <div class="card-value">
                        {{$failed}}
                    </div>

                </div>

            </div>

        </div>


        <div class="history-card">

            <div class="history-title">
                Update History
            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Old Version</th>

                            <th>New Version</th>

                            <th>Status</th>

                            <th>Duration</th>

                            <th>Date</th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($updates as $row)

                        <tr>

                            <td>{{$row->id}}</td>

                            <td>{{$row->old_version}}</td>

                            <td>{{$row->new_version}}</td>

                            <td>

                                @if($row->status=="Success")

                                <span class="success-badge">

                                    Success

                                </span>

                                @else

                                <span class="failed-badge">

                                    Failed

                                </span>

                                @endif

                            </td>

                            <td>

                                {{$row->duration}} sec

                            </td>

                            <td>

                                {{$row->created_at->format('d M Y')}}

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>
