@extends('complaint.layout')
@section('content')
<div>
 
    <form action="{{route('dept.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
          <label for="" class="form-label">اسم الجهة</label>
          <input type="text" class="form-control" name="name" >
         </div>
         <div class="mb-3">
           <label for="" class="form-label">درجة الجهة</label>
           <select class="form-select" aria-label="Default select example">
            <option selected>اختر الدرجة</option>
            @foreach ($level as $lvl)
            <option value={{$lvl->id}}>{{$lvl->level}}</option>
            @endforeach
        </select>
         </div>
         <div class="mb-3">
            <label for="" class="form-label">شعار الجهة</label>
            <input type="file" class="form-control" name="image" >
           </div>
        
           <button type="submit" class="btn btn-primary">حفظ</button>
            
        
        </form>
</div>
@endsection