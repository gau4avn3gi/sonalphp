<!DOCTYPE html>
<html>
<head>
    <title>Test View</title>
</head>
<h1>Test View</h1>
<body>
<table style="border: 1px black solid;">
    <thead>
        <tr style="border: 1px black solid;">
            <th>S.no</th>
            <th>City</th>
            <th>Customer Count</th>
        </tr>
    </thead>
    <tbody >
        @php
            $i =1;
        @endphp
        @foreach ($customer as $res)
        <tr>
            <td style="border: 1px black solid;">{{ $i++ }}</td>
            <td style="border: 1px black solid;">{{ $res->district_name  }}</td>
            <td style="border: 1px black solid;">{{ $res->customer_count }}</td>

        </tr>
        @endforeach

    </tbody>
</table>
<br><br>
<a href="{{ URL::to('/download') }}"><button >PDF</button></a>
</body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

