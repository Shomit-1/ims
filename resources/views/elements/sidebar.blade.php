<header>
<div class="h-100">
    <ul class="menu pb-0" style="height: 97%;overflow: auto;overflow-x:hidden">
        <li>
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('images/icon/dashboard.png') }}"> Dashboard
        </a>
        </li>
        <!-- Master -->
        <li class="dropdwn">
        <a style="cursor:pointer;">
        <img src="{{ asset('images/icon/master.png') }}"> Master&nbsp;&nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i>
        </a>
        <div class="mega_menu">
            <ul>
                <li>
                    <a href="{{route('client.list')}}"><img src="{{ asset('images/icon/car.png') }}"> Client Master </a>
                </li>
                <li>
                    <a href="{{route('vendor.list')}}"><img src="{{ asset('images/icon/parking.png') }}">Vendor Master</a>
                </li>
                <li>
                    <a href="{{route('device_type.list')}}"><img src="{{ asset('images/icon/contractor.png') }}"> Item Category </a>
                </li>
                <li>
                    <a href="{{route('device_model.list')}}"><img src="{{ asset('images/icon/rate.png') }}"> Item Master</a>
                </li>
            </ul>
        </div>
        </li>
        <!-- Master end-->
        <!-- Purchase Module-->
        <li>
            <a href="{{ route('purchase.list') }}">
                <img src="{{asset('images/icon/bill.png')}}"> Purchase Module
            </a>
        </li>
        <!-- Purchase Module end-->
        <!-- Purchase Module -->
        {{-- <li>
            <a href="{{ route('sale.list') }}">
                <img src="{{asset('images/icon/fees.png')}}"> Sale Module
            </a>
        </li> --}}
        <!-- Purchase Module end-->
    </ul>
</div>
</header>
