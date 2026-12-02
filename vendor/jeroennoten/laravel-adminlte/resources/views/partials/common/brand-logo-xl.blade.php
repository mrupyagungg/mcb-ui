<a href="{{ url('/dashboard') }}" class="brand-link text-center"
    style="
        height:auto;
        padding:15px 10px;
        display:block;
        border-bottom:1px solid rgba(255,255,255,.15);
   ">

    {{-- Logo --}}
    <img src="{{ asset('images/logomcb.png') }}" alt="MCB Logo"
        style="
            width:105px;
            height:105px;
            object-fit:contain;
            display:block;
            margin:0 auto 5px auto;
            filter:drop-shadow(0px 3px 5px rgba(0,0,0,.4));
         ">

    {{-- Nama Perusahaan --}}
    <div style="
        color:white;
        text-align:center;
        line-height:1.2;
    ">
        <div style="
            font-size:16px;
            font-weight:700;
            letter-spacing:.5px;
        ">
            PT MEGANTARA
        </div>

        <div style="
            font-size:15px;
            font-weight:700;
            letter-spacing:.5px;
        ">
            CIPTA BERSAUDARA
        </div>

        {{-- Garis --}}
        <div
            style="
            width:50px;
            height:2px;
            background:white;
            opacity:.5;
            margin:8px auto;
        ">
        </div><br>

        {{-- Nama User Login --}}
        <div
            style="
            color:#ffffff;
            font-size:14px;
            font-weight:700;
            margin-top:5px;
            letter-spacing:.3px;
        ">
            {{ Auth::user()->name ?? 'User' }}
        </div>

        {{-- Role User --}}
        <div
            style="
            color:rgba(255,255,255,.65);
            font-size:11px;
            margin-top:4px;
            text-transform:uppercase;
            letter-spacing:1px;
        ">
            {{ Auth::user()->position ?? '' }}
        </div>
    </div>

</a>
