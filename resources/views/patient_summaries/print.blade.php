<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Summary - {{ $patient->full_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="p-4">

<div class="text-end mb-3 no-print">
    <button onclick="window.print()" class="btn btn-success btn-sm">Print</button>
</div>

<h2 class="mb-4">Patient Summary</h2>

<div class="mb-3">
    <strong>Name:</strong> {{ $patient->name }}<br>
    <strong>Age:</strong> {{ $patient->age }}<br>
    <strong>Gender:</strong> {{ $patient->gender }}<br>
</div>

<h4>Medical Histories</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Condition</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        @foreach($patient->MedicalHistories as $history)
        <tr>
            <td>{{ $history->updated_date }}</td>
            <td>{{ $history->condition }}</td>
            <td>{{ $history->notes }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h4>Visit Records</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Physician</th>
        </tr>
    </thead>
    <tbody>
        @foreach($patient->visitRecords as $visit)
        <tr>
            <td>{{ $visit->visit_date }}</td>
            <td>{{ $visit->attending_physician }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
