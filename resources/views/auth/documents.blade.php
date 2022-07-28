@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

<main id="documents" class="cookie">
	<section class="headline">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li><a href="{{ route('home') }}">Начало</a>
						<p></p>
					</li>
					@if(Auth::check() && Auth::user()->isB2b())
						<li><a href="{{ route('b2b.profile') }}">Профил</a>
						<p></p>
						</li>
						@else
						<li><a href="{{ route('login') }}">Профил</a>
						<p></p>
						</li>
						@endif
					<li>Документи</li>
				</ul>
			</span>
		</div>
		<span class="count">
			<h1><strong>Вашите </strong>Документи</h1>
		</span>
	</section>

    <section class="page">
		<span class="count">
			<div class="h5">ПОСЛЕДНО ПОЛУЧЕНИ ДОКУМЕНТИ</div>Вижте информацията и статуса на Вашите поръчки. Освен това можете да изтеглите фактура за всяка от Вашите покупки в PDF формат.<br>
      <div class="order">
          <form action="" method="GET" id="order-form">
            <strong>Подреди по: </strong>
            <span class="slct">
                <select id="order" name="order">
                    <option value="0" {{ $orderInput == 0 ? 'selected' : '' }}>Подразбиране</option>
                    <option value="1" {{ $orderInput == 1 ? 'selected' : '' }}>Очаква плащане</option>
                    <option value="2" {{ $orderInput == 2 ? 'selected' : '' }}>Платена</option>
                </select>
            </span>
          </form>
        </div>
            @foreach($orders as $order)
                @if($order->invoice_file)
			    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr>
                            <th width="80px" align="center" valign="middle" class="trc1">Поръчка </th>
                            <th width="110px" align="center" valign="middle" class="trc2">Дата на поръчка</th>
                            <th align="left" valign="middle" class="trc3">Име на документа</th>
                            <th width="80px" align="center" valign="middle" class="trc5">Тип</th>
                            <th width="80px" align="center" valign="middle" class="trc5">Статус</th>
                            <th width="90px" class="trc6">&nbsp;</th>
                        </tr>
                        <tr>
                            <td align="center" valign="middle" class="trc1"><strong>{{ $order->number }}</strong></td>
                            <td align="center" valign="middle" class="trc2">{{ strftime("%d/%m/%y %H:%M", $order->date) }}</td>
                            <td align="left" valign="middle" class="trc3"><strong>{{ $order->invoice_file }}</strong></td>
                            <td align="center" valign="middle" class="trc5">
                                    <strong>Фактура</strong>
                                </td>
                            <td align="center" valign="middle" class="trc5">
                                @if($order->document_paid)
                                    <span class="paid" style="">Платена</span>
                                @else
                                    <span class="not-paid" style="">Очаква плащане</span>
                                @endif
                            </td>
                            <td align="center" valign="middle" class="trc6 download-btn">
                                <a class="mr-5" href="{{ route('profile.orders.show', $order->number) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13.604" height="14.09" viewBox="0 0 13.604 14.09">
                                        <path id="search_2_" data-name="search (2)" d="M14.381,12.834,11.027,9.346a5.687,5.687,0,1,0-4.354,2.032,5.628,5.628,0,0,0,3.259-1.029l3.379,3.514a.742.742,0,1,0,1.07-1.029ZM6.673,1.484a4.2,4.2,0,1,1-4.2,4.2A4.21,4.21,0,0,1,6.673,1.484Z" transform="translate(-0.984)" fill="#3292ef"/>
                                    </svg>
                                    разгледай
                                </a>
                                <a  href="{{ route('profile.orders.invoice', $order->number) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18.275" height="16.937" viewBox="0 0 18.275 16.937">
                                      <g id="upload" transform="translate(0 -17.25)">
                                        <g id="Group_348" data-name="Group 348" transform="translate(0 17.25)">
                                          <path id="Path_174" data-name="Path 174" d="M17.752,228.228a.521.521,0,0,0-.524.524v4.763a2.35,2.35,0,0,1-2.346,2.346H3.394a2.35,2.35,0,0,1-2.346-2.346v-4.84a.524.524,0,1,0-1.047,0v4.84a3.4,3.4,0,0,0,3.394,3.394H14.882a3.4,3.4,0,0,0,3.394-3.394v-4.763A.524.524,0,0,0,17.752,228.228Z" transform="translate(0 -219.97)" fill="var(--primary)"/>
                                          <path id="Path_175" data-name="Path 175" d="M137.216,21.474l2.436-2.436V29.661a.524.524,0,0,0,1.047,0V19.038l2.436,2.436a.527.527,0,0,0,.368.155.5.5,0,0,0,.368-.155.522.522,0,0,0,0-.741l-3.328-3.328a.53.53,0,0,0-.368-.155.507.507,0,0,0-.368.155l-3.328,3.328a.522.522,0,0,0,.737.741Z" transform="translate(149.313 30.185) rotate(180)" fill="var(--primary)"/>
                                        </g>
                                      </g>
                                    </svg>
                                    свали
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
                @endif
                @if($order->stock_bill_file)
                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                        <tbody>
                            <tr>
                                <th width="80px" align="center" valign="middle" class="trc1">Поръчка </th>
                                <th width="110px" align="center" valign="middle" class="trc2">Дата на поръчка</th>
                                <th align="left" valign="middle" class="trc3">Име на документа</th>
                                <th width="80px" align="center" valign="middle" class="trc5">Тип</th>
                                <th width="80px" align="center" valign="middle" class="trc5">Статус</th>
                                <th width="90px" class="trc6">&nbsp;</th>
                            </tr>
                            <tr>
                                <td align="center" valign="middle" class="trc1"><strong>{{ $order->number }}</strong></td>
                                <td align="center" valign="middle" class="trc2">{{ strftime("%d/%m/%y %H:%M", $order->date) }}</td>
                                <td align="left" valign="middle" class="trc3"><strong>{{ $order->stock_bill_file }}</strong></td>
                                <td align="center" valign="middle" class="trc5">
                                    <strong>Стокова разписка</strong>
                                </td>
                                <td align="center" valign="middle" class="trc5">
                                    @if($order->document_paid)
                                        <span class="paid" style="">Платена</span>
                                    @else
                                        <span class="not-paid" style="">Очаква плащане</span>
                                    @endif
                                </td>
                                <td align="center" valign="middle" class="trc6 download-btn">
                                    <a class="mr-5" href="{{ route('profile.orders.show', $order->number) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13.604" height="14.09" viewBox="0 0 13.604 14.09">
                                            <path id="search_2_" data-name="search (2)" d="M14.381,12.834,11.027,9.346a5.687,5.687,0,1,0-4.354,2.032,5.628,5.628,0,0,0,3.259-1.029l3.379,3.514a.742.742,0,1,0,1.07-1.029ZM6.673,1.484a4.2,4.2,0,1,1-4.2,4.2A4.21,4.21,0,0,1,6.673,1.484Z" transform="translate(-0.984)" fill="#3292ef"/>
                                        </svg>
                                        разгледай
                                    </a>
                                    <a  href="{{ route('profile.orders.invoice', $order->number) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18.275" height="16.937" viewBox="0 0 18.275 16.937">
                                          <g id="upload" transform="translate(0 -17.25)">
                                            <g id="Group_348" data-name="Group 348" transform="translate(0 17.25)">
                                              <path id="Path_174" data-name="Path 174" d="M17.752,228.228a.521.521,0,0,0-.524.524v4.763a2.35,2.35,0,0,1-2.346,2.346H3.394a2.35,2.35,0,0,1-2.346-2.346v-4.84a.524.524,0,1,0-1.047,0v4.84a3.4,3.4,0,0,0,3.394,3.394H14.882a3.4,3.4,0,0,0,3.394-3.394v-4.763A.524.524,0,0,0,17.752,228.228Z" transform="translate(0 -219.97)" fill="var(--primary)"/>
                                              <path id="Path_175" data-name="Path 175" d="M137.216,21.474l2.436-2.436V29.661a.524.524,0,0,0,1.047,0V19.038l2.436,2.436a.527.527,0,0,0,.368.155.5.5,0,0,0,.368-.155.522.522,0,0,0,0-.741l-3.328-3.328a.53.53,0,0,0-.368-.155.507.507,0,0,0-.368.155l-3.328,3.328a.522.522,0,0,0,.737.741Z" transform="translate(149.313 30.185) rotate(180)" fill="var(--primary)"/>
                                            </g>
                                          </g>
                                        </svg>
                                        свали
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @endif
            @endforeach
			<div class="clear"></div>

			<!-- <div align="center"><strong>Нямате извършени поръчки!</strong><br>Може, да направите първата си покупка във всеки един момент.</div>
			<div class="clear"></div> -->

		</span>
    </section>
</main>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#order').change(function() {
                $('#order-form').submit();
            })
        })
    </script>
@endpush
