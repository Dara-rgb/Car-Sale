<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAR-VIP</title>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
		<script src="{{ asset('../js/filament/Morderncar.js')}}"></script>
		<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
		<link rel="stylesheet" href=" {{ asset('../css/Morderncar_picture.css')}} ">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Kdam+Thmor+Pro&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
</head>
<body>


<div class="container-fluid  Position mt-5">
		<div class="container   ">
									<div class="row">
										<div class="col-12 p-1">
                                            <p class="tags ml-0">បានបង្ហោះ​</p>
											<a class="back" href="{{route('cars.license-plate-car-category-see-more', ['Id' => $categorys->id ,'ID' => $brands->id] )}}">ត្រឡប់ក្រោយ</a>
										</div>
									</div>
		</div>
</div>

<div class="container p-1 mt-5">
						
                        
						<div class="row">
                            
                                <div class="col-12">
                                    <div class="card">
                                        <figure>
                                            <img src="{{ asset('storage/'.$posts->gallery) }}" class="card-img-top" alt="...">
											<div class="clip-past-shadow">
												<p class="category">{{ $posts->category->category_name }}</p>
											</div>
											<div class="float-right">
												<p class="discount">{{$posts->discount_text}} {{$posts->discount}}{{$posts->discount_sign}}</p>																			
												<p class="price">{{$posts->price}}{{$posts->currency}}</p>
											</div>
										</figure>
                                        <div class="card-body">
                                            <div class="type">
                                                <h6 class="card-title">{{ $posts->type->text }}</h6>
                                                <p class="float-right" style="margin-top:-41px;">{{ $posts->brand->brand_name }}</p>
                                            </div>
                                            
                                            <p class="card-text  mt-4">{{ $posts->caption }}</p>
                                        </div>
                                        <div class=" p-1 card-model "  >
                                            <h6 class="ml-3">{{ $posts->model }}</h6>
                                            <span  class="float-right mr-3" >{{ $posts->count }}<i class="fas fa-eye"></i></span>
                                            
                                        </div>
                                        
                                        <div class="card-footer">
                                            <p>{{ $posts->created_at }}</p>
                                            <div class=" float-right contact">
												<h6 class="float-left buy">បញ្ជាទិញ<i class="fas fa-hand-point-right icon"></i></h6>
												<a href=" {{ $posts->contact->link_Messenger }} " ><i class="fab fa-facebook-messenger"></i></a>
												<a href=" {{ $posts->contact->link_Telegram }} " ><i class="fab fa-telegram"></i></a>
											</div>
                                        </div>
                                        
                                    </div>
                                </div>
                            
                        </div>
                        <div class="row">
                            @foreach ($pics as $pic)
                                <div class="col-12 mt-3">
                                    <div class="card">
										<figure>
                                            <img src="{{ asset('storage/'.$pic->image) }}" class="card-img-top" alt="...">
											<div class="clip-past-shadow">
												<p class="category">{{ $pic->post->category->category_name }}</p>
											</div>
											<div class="float-right">
												<p class="discount">{{$pic->post->discount_text}} {{$pic->post->discount}}{{$pic->post->discount_sign}}</p>																			
												<p class="price">{{$pic->post->price}}{{$pic->post->currency}}</p>
											</div>
										</figure>
                                        <div class="card-body">
                                            <div class="type">
                                                <h6 class="card-title">{{ $pic->post->type->text }}</h6>
                                                <p class="float-right" style="margin-top:-41px;">{{ $pic->post->brand->brand_name }}</p>
                                            </div>
                                            
                                            <p class="card-text  mt-4">{{ $pic->title }}</p>
                                        </div>
                                        <div class=" p-1 card-model "  >
                                            <h6 class="ml-3">{{ $pic->post->model }}</h6>
                                            <span  class="float-right mr-3" >{{ $pic->post->count }}<i class="fas fa-eye"></i></span>
                                            
                                        </div>
                                        
                                        <div class="card-footer">
                                            <p>{{ $pic->created_at }}</p>
                                            <div class=" float-right contact">
												<h6 class="float-left buy">បញ្ជាទិញ<i class="fas fa-hand-point-right icon"></i></h6>
												<a href=" {{ $pic->post->contact->link_Messenger }} " ><i class="fab fa-facebook-messenger"></i></a>
												<a href=" {{ $pic->post->contact->link_Telegram }} " ><i class="fab fa-telegram"></i></a>
											</div>
                                        </div>
                                        
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
						
</div>

<div class="container-fluid on-footer mt-5">
					<div class="row">
						<div class="col-sm-6 col-xs-12 mt-3 text-center">
							<h5 class="w-50  text-center  mb-4 mx-auto"><i class="fas fa-warehouse mr-3"></i>អាស័យដ្ឋាន</h5>
							<div class="text-center w-100 mx-auto  address">
								@foreach ($addresses as $address)
									<a href="{{$address->google_maps}}">
										<p class="float-left pr-2">ចុចទីនេះ <i class="fas fa-hand-point-right icon"></i> {{$address->no}}</p>
										<p class="float-left pr-2">{{$address->st}}</p>
										<p class="float-left pr-2">{{$address->village}}</p>
										<p class="float-left pr-2">{{$address->commune}}</p>
										<p class="float-left pr-2">{{$address->district}}</p>
										<p class="float-left pr-2">{{$address->province}}</p>
										<p class="float-left pr-2">{{$address->country}}</p>
									</a>
								@endforeach
							</div>
						</div>
						<div class="col-sm-6 col-xs-12 col-6-img text-center mt-3 ">
							<h5 class="w-50 pl-2  text-left mb-4 mx-auto"><i class="fas fa-phone-alt mr-3"></i>ទំនាក់ទំនងតាមលេខទូរស័ព្ទ</h5>
							<div class="phone text-left w-50 mx-auto">
								@foreach ($phonenumbers as $phonenumber)
									<p><img src="{{ asset('storage/'.$phonenumber->phone_image) }}" alt="">. {{$phonenumber->phone_system}} <i class="fas fa-phone-square"></i></p>
								@endforeach
							</div>
						</div>
					</div>
				</div>
				<div class="container-fluid  footer ">
					<div class="row row-footer ">
						<div class="col-12 d-flex justify-content-center col-12-footer">
							<img  src="{{ asset('../logo/CarLogo-1 copy.png') }}" alt="">
						</div>
					</div>
				</div>

</body>
</html>