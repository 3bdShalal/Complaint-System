@extends('complaint.layout')
@section('content')
<div>
    <!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Marie Curie -->
    <table class="table table-striped">
        <thead>
            <tr>
              <th scope="تسلسل">#</th>
              <th scope="عنوان الشكوى">First</th>
              <th scope="تاريخ تقديم الشكوى">Last</th>
              <th scope="الجهة المقدم لها الشكوى">Department</th>
            </tr>
          </thead>
          <tbody>
    @foreach ($complaint as $item)
    
        <tr>
            <th scope="row"></th>
            <td>{{$item->id}}</td>
            <td>{{$item->title}}</td>
            <td>{{$item->timestamp}}</td>
            <td>{{$item->department}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
