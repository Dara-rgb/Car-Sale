<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Picture;
use App\Models\Post;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Address;
use App\Models\Phonenumber;
use App\Models\Accessory;
use App\Models\Accessorypicture;

class PostController extends Controller
{
    //Home-page
    public function index(){
        $cars = Post::orderBy('id', 'DESC')->get();
        $banners = Banner::orderBy('id', 'DESC')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.index', compact("cars","banners","brands","addresses","phonenumbers"));
    }

    public function picture($id){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.picture', compact("pics","posts","addresses","phonenumbers"));
    }

    public function index_see_more(){
        $cars = Post::orderBy('id', 'DESC')->get();
        $banners = Banner::orderBy('id', 'DESC')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.index-see-more', compact("cars","banners","brands","addresses","phonenumbers"));
    }

    public function picture_see_more($id){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.picture-see-more', compact("pics","posts","addresses","phonenumbers"));
    }

    public function search(Request $request){
        $query = $request->input('query');
        $results = Post::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();

        return view('cars.search', compact("results","query","addresses","phonenumbers"));
    }

    public function search_picture(Request $request,$ids){
        $query = $request->input('query');
        $results = Post::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$ids)->get();
        $posts = Post::find($ids);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.search-picture', compact("results","query","pics","posts","addresses","phonenumbers"));
    }

    public function banner($iD){
        $cars = Post::orderBy('id', 'DESC')->where('banner_id',$iD)->get();
        $banners = Banner::find($iD);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.banner', compact("cars","banners","addresses","phonenumbers"));
    }

    public function banner_picture($id,$iD){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $banners = Banner::find($iD);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.banner-picture', compact("pics","posts","banners","addresses","phonenumbers"));
    }

    public function brand($ID){
        $cars = Post::orderBy('id', 'DESC')->where('brand_id',$ID)->get();
        $categorys = Category::orderBy('id', 'ASC')->get();
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.brand', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function brand_picture($id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.brand-picture', compact("pics","posts","brands","addresses","phonenumbers"));
    }

    public function brand_see_more($ID){
        $cars = Post::orderBy('id', 'DESC')->where('brand_id',$ID)->get();
        $categorys = Category::orderBy('id', 'DESC')->get();
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.brand-see-more', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function brand_picture_see_more($id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.brand-picture-see-more', compact("pics","posts","brands","addresses","phonenumbers"));
    }

    public function category($id,$ID){

        $cars = Post::orderBy('id', 'DESC')->where('category_id',$id)->where('brand_id',$ID)->get();
        $categorys = Category::find($id);
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.category', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function category_picture($id,$Id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $categorys = Category::find($Id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.category-picture', compact("pics","posts","categorys","brands","addresses","phonenumbers"));
    }

    public function category_see_more($id,$ID){

        $cars = Post::orderBy('id', 'DESC')->where('category_id',$id)->where('brand_id',$ID)->get();
        $categorys = Category::find($id);
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.category-see-more', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function category_picture_see_more($id,$Id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $categorys = Category::find($Id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.category-picture-see-more', compact("pics","posts","categorys","brands","addresses","phonenumbers"));
    }

    //Tax-paper-car
    public function tax_paper_car(){
        $cars = Post::orderBy('id', 'DESC')->where('type_id','1')->get();
        $banners = Banner::orderBy('id', 'DESC')->where('type_id','1')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car', compact("cars","banners","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_picture($id){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-picture', compact("pics","posts","addresses","phonenumbers"));
    }

    public function tax_paper_car_see_more(){
        $cars = Post::orderBy('id', 'DESC')->where('type_id','1')->get();
        $banners = Banner::orderBy('id', 'DESC')->where('type_id','1')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-see-more', compact("cars","banners","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_picture_see_more($id){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-picture-see-more', compact("pics","posts","addresses","phonenumbers"));
    }

    public function tax_paper_car_search(Request $request){
        $query = $request->input('query');
        $results = Post::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();

        return view('cars.tax-paper-car-search', compact("results","query","addresses","phonenumbers"));
    }

    public function tax_paper_car_search_picture(Request $request,$ids){
        $query = $request->input('query');
        $results = Post::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$ids)->get();
        $posts = Post::find($ids);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-search-picture', compact("results","query","pics","posts","addresses","phonenumbers"));
    }

    public function tax_paper_car_banner($iD){
        $cars = Post::orderBy('id', 'DESC')->where('banner_id',$iD)->where('type_id','1')->get();
        $banners = Banner::find($iD);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-banner', compact("cars","banners","addresses","phonenumbers"));
    }

    public function tax_paper_car_banner_picture($id,$iD){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $banners = Banner::find($iD);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-banner-picture', compact("pics","posts","banners","addresses","phonenumbers"));
    }

    public function tax_paper_car_brand($ID){
        $cars = Post::orderBy('id', 'DESC')->where('brand_id',$ID)->where('type_id','1')->get();
        $categorys = Category::orderBy('id', 'ASC')->get();
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-brand', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_brand_picture($id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-brand-picture', compact("pics","posts","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_brand_see_more($ID){
        $cars = Post::orderBy('id', 'DESC')->where('brand_id',$ID)->where('type_id','1')->get();
        $categorys = Category::orderBy('id', 'DESC')->get();
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-brand-see-more', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_brand_picture_see_more($id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-brand-picture-see-more', compact("pics","posts","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_category($id,$ID){

        $cars = Post::orderBy('id', 'DESC')->where('category_id',$id)->where('brand_id',$ID)->where('type_id','1')->get();
        $categorys = Category::find($id);
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-category', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_category_picture($id,$Id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $categorys = Category::find($Id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-category-picture', compact("pics","posts","categorys","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_category_see_more($id,$ID){

        $cars = Post::orderBy('id', 'DESC')->where('category_id',$id)->where('brand_id',$ID)->where('type_id','1')->get();
        $categorys = Category::find($id);
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-category-see-more', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function tax_paper_car_category_picture_see_more($id,$Id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $categorys = Category::find($Id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.tax-paper-car-category-picture-see-more', compact("pics","posts","categorys","brands","addresses","phonenumbers"));
    }

    //License-plate-car
    public function license_plate_car(){
        $cars = Post::orderBy('id', 'DESC')->where('type_id','2')->get();
        $banners = Banner::orderBy('id', 'DESC')->where('type_id','2')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car', compact("cars","banners","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_picture($id){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-picture', compact("pics","posts","addresses","phonenumbers"));
    }

    public function license_plate_car_see_more(){
        $cars = Post::orderBy('id', 'DESC')->where('type_id','2')->get();
        $banners = Banner::orderBy('id', 'DESC')->where('type_id','2')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-see-more', compact("cars","banners","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_picture_see_more($id){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-picture-see-more', compact("pics","posts","addresses","phonenumbers"));
    }

    public function license_plate_car_search(Request $request){
        $query = $request->input('query');
        $results = Post::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();

        return view('cars.license-plate-car-search', compact("results","query","addresses","phonenumbers"));
    }

    public function license_plate_car_search_picture(Request $request,$ids){
        $query = $request->input('query');
        $results = Post::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$ids)->get();
        $posts = Post::find($ids);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-search-picture', compact("results","query","pics","posts","addresses","phonenumbers"));
    }

    public function license_plate_car_banner($iD){
        $cars = Post::orderBy('id', 'DESC')->where('banner_id',$iD)->where('type_id','2')->get();
        $banners = Banner::find($iD);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-banner', compact("cars","banners","addresses","phonenumbers"));
    }

    public function license_plate_car_banner_picture($id,$iD){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $banners = Banner::find($iD);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-banner-picture', compact("pics","posts","banners","addresses","phonenumbers"));
    }

    public function license_plate_car_brand($ID){
        $cars = Post::orderBy('id', 'DESC')->where('brand_id',$ID)->where('type_id','2')->get();
        $categorys = Category::orderBy('id', 'ASC')->get();
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-brand', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_brand_picture($id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-brand-picture', compact("pics","posts","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_brand_see_more($ID){
        $cars = Post::orderBy('id', 'DESC')->where('brand_id',$ID)->where('type_id','2')->get();
        $categorys = Category::orderBy('id', 'DESC')->get();
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-brand-see-more', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_brand_picture_see_more($id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-brand-picture-see-more', compact("pics","posts","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_category($id,$ID){

        $cars = Post::orderBy('id', 'DESC')->where('category_id',$id)->where('brand_id',$ID)->where('type_id','2')->get();
        $categorys = Category::find($id);
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-category', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_category_picture($id,$Id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $categorys = Category::find($Id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-category-picture', compact("pics","posts","categorys","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_category_see_more($id,$ID){

        $cars = Post::orderBy('id', 'DESC')->where('category_id',$id)->where('brand_id',$ID)->where('type_id','2')->get();
        $categorys = Category::find($id);
        $brands = Brand::find($ID);
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-category-see-more', compact("cars","categorys","brands","addresses","phonenumbers"));
    }

    public function license_plate_car_category_picture_see_more($id,$Id,$ID){
        $pics  = Picture::orderBy('id', 'ASC')->where('post_id',$id)->get();
        $posts = Post::find($id);
        $categorys = Category::find($Id);
        $brands = Brand::find($ID);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.license-plate-car-category-picture-see-more', compact("pics","posts","categorys","brands","addresses","phonenumbers"));
    }

    //Accessory
    public function accessory(){
        $cars = Accessory::orderBy('id', 'DESC')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.accessory', compact("cars","addresses","phonenumbers"));
    }

    public function accessory_picture($id){
        $pics  = Accessorypicture::orderBy('id', 'ASC')->where('accessory_id',$id)->get();
        $posts = Accessory::find($id);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.accessory-picture', compact("pics","posts","addresses","phonenumbers"));
    }

    public function accessory_search(Request $request){
        $query = $request->input('query');
        $results = Accessory::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();

        return view('cars.accessory-search', compact("results","query","addresses","phonenumbers"));
    }

    public function accessory_search_picture(Request $request,$ids){
        $query = $request->input('query');
        $results = Accessory::where('caption', 'like', '%' . $query . '%')->orwhere( 'model', 'like', '%' . $query . '%')->get();
        $pics  = Accessorypicture::orderBy('id', 'ASC')->where('accessory_id',$ids)->get();
        $posts = Accessory::find($ids);
        $posts->increment('count');
        $addresses = Address::orderBy('id', 'DESC')->get();
        $phonenumbers = Phonenumber::orderBy('id', 'ASC')->get();
        return view('cars.accessory-search-picture', compact("results","query","pics","posts","addresses","phonenumbers"));
    }







    /*public function see_more_than(){
        $cars = Post::orderBy('id', 'DESC')->get();
        $banners = Banner::orderBy('id', 'DESC')->get();
        $brands = Brand::orderBy('id', 'DESC')->get();
        return view('cars.see-more-than', compact("cars","banners","brands"));
    }

    public function see_more_brand($id){
        $allcar = Post::orderBy('id', 'DESC')->where('brand_id',$id)->get();
        $allcategory = Category::orderBy('id', 'DESC')->where('brand_id',$id)->get();
        $brand = Brand::find($id);
        return view('cars.see-more-brand', compact("allcar","allcategory","brand"));
    }
    
    public function see_more_than_brand($id){
        $allcar = Post::orderBy('id', 'DESC')->where('brand_id',$id)->get();
        $allcategory = Category::orderBy('id', 'DESC')->where('brand_id',$id)->get();
        $brand = Brand::find($id);
        return view('cars.see-more-than-brand', compact("allcar","allcategory","brand"));
    }

    public function see_more_category($id){
        $allcar = Post::orderBy('id', 'DESC')->where('category_id',$id)->get();
        $allcategory = Category::find($id);
        return view('cars.see-more-category', compact("allcar","allcategory"));
    }*/

    
    


    public function see_more_tax_paper($id){
        $allcar = Post::orderBy('id', 'DESC')->where('brand_id',$id)->where('type_id','1')->get();
        $brand = Brand::find($id);
        return view('cars.see-more-tax-paper', compact("allcar","brand"));
    }

    public function see_more_license_plate($id){
        $allcar = Post::orderBy('id', 'DESC')->where('brand_id',$id)->where('type_id','2')->get();
        $brand = Brand::find($id);
        return view('cars.see-more-license-plate', compact("allcar","brand"));
    }
}
