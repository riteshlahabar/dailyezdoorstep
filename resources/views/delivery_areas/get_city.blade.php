@if(count($city))
    @foreach($city as $row)
        <option value="{{$row->id}}" @if(isset($city_id) && $city_id !='') @if($row->id == $city_id) selected @endif @endif>{{$row->city_name}}</option>
    @endforeach
@endif