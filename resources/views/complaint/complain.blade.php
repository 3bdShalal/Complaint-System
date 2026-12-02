@extends('complaint.layout')
@section('content')

@if ($message = Session::get('success'))
<div class="alert alert-success" role="alert">
 {{$message}}
</div>
@endif
<div>
  
    <!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Marie Curie -->
    <div class='container p-5'>


        <form action="{{route('complaint.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
          <label for="" class="form-label">عنوان الشكوى</label>
          <input type="text" class="form-control" name="title" >
         </div>
         <div class="mb-3">
           <label for="" class="form-label">تفاصيل الشكوى</label>
           <textarea class="form-control" name="details" id="" rows="3"></textarea>
         </div>
         <div class="mb-3">
            <label for="" class="form-label">الجهة المراد تقديم الشكوى إليها</label>
            <select class="form-select" aria-label="Default select example">
                <option selected>اختر الجهة</option>
                @foreach ($department as $dept)
                <option value={{$dept->id}}>{{$dept->title}}</option>
                @endforeach
            </select>
                
            </ul>
           </div>
        
           <button type="submit" class="btn btn-primary">حفظ</button>
         
        
        </form>
           
        
        </div>
</div>
@endsection