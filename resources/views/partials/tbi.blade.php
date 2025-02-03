@if($tbi->showTbi())
    @if($tbi->showTable())
        @if($tbi->showSpanTitle())
            <span style="font-size:22px;font-weight:bold;">{{ $paramstbi['tbi_zaglavie'] }}</span> <span style="font-size:18px;">{{ $paramstbi['tbi_opisanie'] }}</span> {{ $paramstbi['tbi_product'] }}
        @endif
        <table width="100%" border="0" align="center" style="border:none;">
            @if($tbi->isZeroInterest())
                <tr>
                    <td colspan="2" valign="bottom" style="padding-bottom:0px;border:none;">
                        <span style="color:<?php echo $tbi_btn_color; ?>;font-size:11pt;font-weight:bold;">Можете да закупите продукта с 0% лихва!</span>
                    </td>
                </tr>
            @endif
            <tr>
                @if($tbi->getButtonPosition() == 1)
                    <td>
                        <p style="color:{{ $tbi->getBtnColor() }}font-size:11pt;font-weight:bold;">Само за {{ $tbi->getVnoska() }} лв. на месец</p>
                    </td>
                    <td>
                        @if($tbi->getParams()['tbi_custom_button_status'] == 'Yes')
                            <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}_hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}.png'">
                        @else
                            <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}-hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png'">
                        @endif
                    </td>
                @elseif($tbi->getButtonPosition() == 2)
                    <td style="text-align:center; padding:15px 5px;border:none;">
                        @if($tbi->getParams()['tbi_custom_button_status'] == 'Yes')
                            <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}_hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}.png'">
                        @else
                            <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}-hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png'">
                        @endif
                    </td>
                    <td style="vertical-align:middle;text-align:center; padding:15px 5px;border:none;">
                        <p style="color:{{ $tbi->getBtnColor() }}font-size:11pt;font-weight:bold;">Само за {{ $tbi->getVnoska() }} лв. на месец</p>
                    </td>
                @elseif($tbi->getButtonPosition() == 3)
                    <td style="text-align:center; padding:15px 5px;border:none;">
                        @if($tbi->getParams()['tbi_custom_button_status'] == 'Yes')
                            <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}_hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/custom_buttons/{{ config('website.unicid') }}.png'">
                        @else
                            <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}-hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png'">
                        @endif
                        <p style="color:{{ $tbi->getBtnColor() }}font-size:11pt;font-weight:bold;">Само за {{ $tbi->getVnoska() }} лв. на месец</p>
                    </td>
                @endif
            </tr>
        </table>
    @else
        @if($tbi->showDescription())
            {{ $tbi->getDescription() }}
        @endif
        <img id="btn_tbi" style="padding-bottom: 5px;cursor:pointer;" src="https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png" alt="Кредитен модул TBI Bank 19.68" onmouseover="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}-hover.png'" onmouseout="this.src='https://tbibank.support/calculators/assets/img/buttons/{{ $tbi->getParams()['tbi_btn_theme'] }}.png'">
    @endif

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://tbibank.support/calculators/assets/css/{{ $tbi->getTheme() }}">
    <div id="tbi_box" class="modal">
        <div class="modal-content">
            <div id="tbi_body" class="modal-body">
                <div class="tbi_PopUp_Detailed_v1">
                    <div class="tbi_Mask">
                       <img src="https://tbibank.support/calculators/assets/img/tbi1.png" class="tbi_header">
                       <p class="tbi_product_name" id="tbi_product_name"></p>
                       <div class="tbi_body_panel">
                          <div class="tbi_body_panel_left">
                             <div class="tbi_txt_left">Цена на стоките /лв./</div>
                          </div>
                          <div class="tbi_body_panel_right"><input type="text" class="tbi_txt_right" id="price_input" name="price_input" readonly="readonly" v-model="itemPrice"></div>
                       </div>
                       <div class="tbi_body_panel">
                          <div class="tbi_body_panel_left">
                             <div class="tbi_txt_left">Срок на кредита /м./</div>
                          </div>
                          <div class="tbi_body_panel_right">
                             <select onchange="document.getElementById('parva_input').value='0.00';preizcisli_tbi(this, document.getElementById('zastrahovka_input'), document.getElementById('parva_input'));" name="pogasitelni_vnoski_input" id="pogasitelni_vnoski_input" class="tbi_txt_right" >
                                <option value="3">3 месеца</option>
                                <option value="4">4 месеца</option>
                                <option value="6">6 месеца</option>
                                <option value="9">9 месеца</option>
                                <option value="12" selected>12 месеца</option>
                                <option value="15">15 месеца</option>
                                <option value="18">18 месеца</option>
                                <option value="24">24 месеца</option>
                                <option value="30">30 месеца</option>
                                <option value="36">36 месеца</option>
                                <option value="42">42 месеца</option>
                                <option value="48">48 месеца</option>
                             </select>
                          </div>
                       </div>
                       <div class="tbi_body_panel">
                          <div class="tbi_body_panel_left">
                             <div class="tbi_txt_left">Защита на покупката</div>
                          </div>
                          <div class="tbi_body_panel_right">
                             <select onchange="preizcisli_tbi(document.getElementById('pogasitelni_vnoski_input'), this, document.getElementById('parva_input'));" name="zastrahovka_input" id="zastrahovka_input" class="tbi_txt_right" >
                                <option value="n" selected>Без защита</option>
                                <option value="z">Защита на кредита</option>
                                <option value="zb">Защита на кредита + УРЕДА</option>
                             </select>
                          </div>
                       </div>
                       <div class="tbi_body_panel">
                          <div class="tbi_body_panel_check">
                             <div>
                                <input type="checkbox" class="tbi_checkbox" id="tbi_parva_chec" title="Ако искате да използвате полето за Първоначална Вноска, моля отбележете тази отметка!" onchange="(function(){var tbi_parva_input=document.getElementById('parva_input');var tbi_chk_box=document.getElementById('tbi_parva_chec');if(tbi_chk_box.checked){tbi_parva_input.readOnly=false;return false;}else{tbi_parva_input.readOnly=true;return false;};})();return false;" />
                                <div class="tbi_checkmark"></div>
                             </div>
                          </div>
                          <div class="tbi_body_panel_left_check"><label for="tbi_parva_chec" class="tbi_txt_left_check">Първоначална вноска към търговеца</label></div>
                          <div class="tbi_body_panel_right"><input class="tbi_txt_right" readonly="readonly" type="text" name="parva_input" id="parva_input" value="0.00" onkeypress="return isNumberKey(event);" onkeyup="return ispogoliamo(document.getElementById('price_input'), this);" onblur="preizcisli_tbi(document.getElementById('pogasitelni_vnoski_input'), document.getElementById('zastrahovka_input'), document.getElementById('parva_input'));" onfocus="if(!this.readOnly){this.value='';};return false;" /></div>
                       </div>
                       <input type="hidden" id="taksa_input" value="0" />
                       <div class="tbi_body_panel">
                          <div class="tbi_body_panel_row"></div>
                       </div>
                       <div class="tbi_body_panel">
                          <div class="tbi_body_panel_left_bottom">
                             <div class="tbi_txt_panel">
                                <div class="tbi_txt_panel_row">
                                   <div class="tbi_body_panel_check">
                                      <input type="checkbox" class="tbi_checkbox" name="uslovia" value="uslovia" id="uslovia" onclick="(function(event){var chall = document.getElementById('uslovia'); var ch1 = document.getElementById('uslovia1'); var ch2 = document.getElementById('uslovia2'); var ch3 = document.getElementById('uslovia3'); if (chall.checked == true){ ch1.checked = true; ch2.checked = true; ch3.checked = true; }else{ ch1.checked = false; ch2.checked = false; ch3.checked = false; }})();" onchange="(function(event){var chall = document.getElementById('uslovia'); var btntbinext = document.getElementById('buy_tbicredit'); if (chall.checked == true){ btntbinext.style.backgroundColor = '#ff6600'; }else{ btntbinext.style.backgroundColor = '#FFB482'; }})();" />
                                      <div class="tbi_checkmark"></div>
                                   </div>
                                   <div class="tbi_txt_panel_txt">
                                      <label for="uslovia" class="tbi_txt_panel_txt_label">Приемам общите условия&nbsp;</label>
                                      <div class="tbi_link" id="uslovia_link" onclick="(function(event){ var uslovia_div = document.getElementById('uslovia_div'); var uslovia_link = document.getElementById('uslovia_link'); if (uslovia_div.style.display == 'none'){uslovia_div.style.display = 'block'; uslovia_link.innerHTML = '/скрий/&nbsp;&#9660;';}else{uslovia_div.style.display = 'none'; uslovia_link.innerHTML = '/подробно/&nbsp;&#9650;';} })();">/подробно/&nbsp;&#9650;</div>
                                   </div>
                                </div>
                                <div id="uslovia_div" style="display:none;">
                                   <div class="tbi_txt_panel_row">
                                      <div class="tbi_body_panel_check">
                                         <input type="checkbox" class="tbi_checkbox" name="uslovia1" value="uslovia1" id="uslovia1" onclick="(function(event){var chall = document.getElementById('uslovia'); var ch1 = document.getElementById('uslovia1'); var ch2 = document.getElementById('uslovia2'); if ((ch1.checked == true) && (ch2.checked == true)){ chall.checked = true; }else{chall.checked = false;}})();" onchange="(function(event){var chall = document.getElementById('uslovia'); var ch1 = document.getElementById('uslovia1'); var ch2 = document.getElementById('uslovia2'); var btntbinext = document.getElementById('buy_tbicredit'); if ((ch1.checked == true) && (ch2.checked == true)){ btntbinext.style.backgroundColor = '#ff6600'; }else{ btntbinext.style.backgroundColor = '#FFB482'; }})();" />
                                         <div class="tbi_checkmark"></div>
                                      </div>
                                      <div class="tbi_txt_panel_txt"><label for="uslovia1" class="tbi_txt_panel_txt_label">Давам изричното си съгласие, по смисъла на чл. 6 от Регламента, Банката да предоставя личните ми данни нa 4финанс или друг кредитор и обратно. <a href="https://tbibank.support/calculators/assets/img/iskane_tbi.pdf" class="tbi_link" title="ЗАЯВЛЕНИЕ-ДЕКЛАРАЦИЯ ЗА УСТАНОВЯВАНЕ НА ДОГОВОРНИ ОТНОШЕНИЯ." target="_blank">&nbsp;/Прочети подробно тук/</a></label></div>
                                   </div>
                                   <div class="tbi_txt_panel_row">
                                      <div class="tbi_body_panel_check">
                                         <input type="checkbox" class="tbi_checkbox" name="uslovia2" value="uslovia2" id="uslovia2" onclick="(function(event){var chall = document.getElementById('uslovia'); var ch1 = document.getElementById('uslovia1'); var ch2 = document.getElementById('uslovia2'); if ((ch1.checked == true) && (ch2.checked == true)){ chall.checked = true; }else{chall.checked = false;}})();" onchange="(function(event){var chall = document.getElementById('uslovia'); var ch1 = document.getElementById('uslovia1'); var ch2 = document.getElementById('uslovia2'); var btntbinext = document.getElementById('buy_tbicredit'); if ((ch1.checked == true) && (ch2.checked == true)){ btntbinext.style.backgroundColor = '#ff6600'; }else{ btntbinext.style.backgroundColor = '#FFB482'; }})();" />
                                         <div class="tbi_checkmark"></div>
                                      </div>
                                      <div class="tbi_txt_panel_txt"><label for="uslovia2" class="tbi_txt_panel_txt_label">Давам изричното си съгласие, по смисъла на чл. 6 от Регламента, Банката, съответно 4финанс или друг кредитор, да изисква, получава, обработва и съхранява мои лични данни.<a href="https://tbibank.support/calculators/assets/img/iskane_tbi.pdf" class="tbi_link" title="ЗАЯВЛЕНИЕ-ДЕКЛАРАЦИЯ ЗА УСТАНОВЯВАНЕ НА ДОГОВОРНИ ОТНОШЕНИЯ." target="_blank">&nbsp;/Прочети подробно тук/</a></label></div>
                                   </div>
                                   <div class="tbi_txt_panel_row">
                                      <div class="tbi_body_panel_check">
                                         <input type="checkbox" class="tbi_checkbox" name="uslovia3" value="uslovia3" id="uslovia3" />
                                         <div class="tbi_checkmark"></div>
                                      </div>
                                      <div class="tbi_txt_panel_txt"><label for="uslovia3" class="tbi_txt_panel_txt_label">Давам изричното си съгласие да ми бъдат изпращани писма с рекламно и промоционално съдържание чрез наличните канали за дистанционна комуникация, включително и такива, свързани с предлагането на други финансови или комбинирани продукти, предоставяни от трети лица с участието на Банката, съответно 4финанс или друг кредитор.<a href="https://tbibank.support/calculators/assets/img/iskane_tbi.pdf" class="tbi_link" title="ЗАЯВЛЕНИЕ-ДЕКЛАРАЦИЯ ЗА УСТАНОВЯВАНЕ НА ДОГОВОРНИ ОТНОШЕНИЯ." target="_blank">&nbsp;/Прочети подробно тук/</a></label></div>
                                   </div>
                                </div>
                             </div>
                             <div class="tbi_btn_panel">
                                <div class="tbi_btn_next" id="buy_tbicredit" onclick="(function(){if ('n' == 'n'){tbibuy(document.getElementById('comment'), document.getElementById('pogasitelni_vnoski_input'), document.getElementById('zastrahovka_input'), document.getElementById('parva_input'), document.getElementById('mesecna_vnoska_input'), document.getElementById('gpr_input'), document.getElementById('uslovia'), document.getElementById('uslovia3')); return false;}else{tbibuy(document.getElementById('comment'), document.getElementById('pogasitelni_vnoski_input'), document.getElementById('zastrahovka_input'), document.getElementById('parva_input'), document.getElementById('mesecna_vnoska_input'), document.getElementById('gpr_input'), document.getElementById('uslovia'), document.getElementById('uslovia3')); return false;}})(); return false;">ПРОДЪЛЖИ</div>
                                <div class="tbi_btn_cancel" id="back_tbicredit" onclick="close_tbi_box();">ОТКАЖИ</div>
                             </div>
                          </div>
                          <div class="tbi_body_panel_right_bottom">
                             <div class="tbi_mesecna_panel">
                                <div class="tbi_mesecna_txt">Месечна вноска /лв./</div>
                                <div><input class="tbi_mesecna_price" type="text" name="mesecna_vnoska_input" id="mesecna_vnoska_input" readonly="readonly" value="21.65" /></div>
                             </div>
                             <div class="tbi_sumi_panel">
                                <div class="tbi_kredit_panel">
                                   <div class="tbi_sumi_txt">Общ размер на кредита</div>
                                   <div><input class="tbi_sumi_price" type="text" name="obshto_input" readonly="readonly" value="219.99" /></div>
                                   <div class="tbi_sumi_txt">лв.</div>
                                </div>
                                <div class="tbi_dalzima_panel">
                                   <div class="tbi_sumi_txt">Обща дължима сума</div>
                                   <div><input class="tbi_sumi_price" type="text" name="obshtozaplashtane_input" readonly="readonly" value="259.85" /></div>
                                   <div class="tbi_sumi_txt">лв.</div>
                                </div>
                             </div>
                             <input type="hidden" name="comment" id="comment" value="" />
                             <div class="tbi_sumi_panel">
                                <div class="tbi_kredit_panel">
                                   <div class="tbi_sumi_txt">ГПР</div>
                                   <div><input class="tbi_sumi_price" type="text" name="gpr_input" id="gpr_input" readonly="readonly" value="36.90" /></div>
                                   <div class="tbi_sumi_txt">%</div>
                                </div>
                                <div class="tbi_dalzima_panel">
                                   <div class="tbi_sumi_txt">ГЛП</div>
                                   <div><input class="tbi_sumi_price" type="text" name="glp_input" id="glp_input" readonly="readonly" value="31.92" /></div>
                                   <div class="tbi_sumi_txt">%</div>
                                </div>
                             </div>
                          </div>
                       </div>
                       <div class="tbi_body_panel_footer">
                          <div class="tbi_body_panel_left">
                             <div class="tbi_txt_footer"><a target="_blank" class="tbi_link_footer" href="https://tbibank.support/calculators/assets/img/TBI_zivot.pdf">Информация за защита на кредита</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a target="_blank" class="tbi_link_footer" href="https://tbibank.support/procedure.php">Процедури за онлайн покупка</a></div>
                          </div>
                          <div class="tbi_body_panel_right">
                             <div class="tbi_txt_footer">C.C.Ver. 2.2.3</div>
                          </div>
                       </div>
                    </div>
                 </div>
            </div>
        </div>
    </div>
    @if($tbi->getParams()['tbi_container_status'] == 'Yes')
        <div class="tbi_float" onclick="@if(!$tbi->isMobile())tbiChangeContainer();@endif">
            <img src="https://tbibank.support/dist/img/tbi_logo.png" class="tbi-my-float">
        </div>
        <div class="tbi-label-container">
            <i class="fa fa-play fa-rotate-180 tbi-label-arrow"></i>
            <div class="tbi-label-text">
                <div style="padding-bottom:5px;"></div>
                <img src="{{ $tbi->getPicture() }}">
                <div style="font-size:16px;padding-top:3px;">{{ $tbi->getParams()['tbi_container_txt1'] }}</div>
                <p style="font-size:14px;">{{ $tbi->getParams()['tbi_container_txt2'] }}</p>
                <div class="tbi-label-text-a"><a href="https://tbibank.support/calculators/assets/img/Procedura%20Online%20TBI%20Bank-2017.pdf" target="_blank" alt="ИНФОРМАЦИЯ ЗА ОНЛАЙН ПАЗАРУВАНЕ НА КРЕДИТ С TBI BANK">ИНФОРМАЦИЯ ЗА ОНЛАЙН ПАЗАРУВАНЕ НА КРЕДИТ!</a></div>
            </div>
        </div>
    @endif

    
@endif

@push('head_styles')
    <style>
        *{padding:0;margin:0;}

        /* fontawesom */
        @font-face {
            font-family: 'FontAwesome';
            src: url('../fonts/fontawesome-webfont.eot?v=5');
            src: url('../fonts/fontawesome-webfont.eot?#iefix&v=4.4.0') format('embedded-opentype'), url('../fonts/fontawesome-webfont.woff2?v=5') format('woff2'), url('../fonts/fontawesome-webfont.woff?v=5') format('woff'), url('../fonts/fontawesome-webfont.ttf?v=5') format('truetype'), url('../fonts/fontawesome-webfont.svg?v=5#fontawesomeregular') format('svg');
            font-weight: normal;
            font-style: normal;
        }
        .fa {
            display: inline-block;
            font: normal normal normal 14px/1 FontAwesome;
            font-size: inherit;
            text-rendering: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .fa-square:before {
            content: "\f0c8";
        }
        .fa-play:before {
            content: "\f04b";
        }
        .fa-rotate-180 {
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=2);
            -webkit-transform: rotate(180deg);
            -ms-transform: rotate(180deg);
            transform: rotate(180deg);
        }
        :root .fa-rotate-180 {
            filter: none;
        }
        /* fontawesom */

        /* tbi float */
        .tbi-label-container{
            z-index:999;
            position:fixed;
            top:calc(100% / 2 - 130px);
            left:67px;
            display:table;
            visibility: hidden;
        }
        .tbi-label-text{
            width:410px;
            height:260px;
            color:#696969;
            background:#f5f5f5;
            display:table-cell;
            vertical-align:top;
            padding-left:5px;
            border:1px solid #f18900;
            border-radius:3px;
        }
        .tbi-label-text-a{
            text-align:center;
        }
        .tbi-label-text-a a{
            color:#b73607;
        }
        .tbi-label-text-a a:hover{
            color:#672207;
            text-decoration:underline;
        }
        .tbi-label-arrow{
            display:table-cell;
            vertical-align:middle;
            color:#f5f5f5;
            opacity:1;
        }
        .tbi_float{
            z-index:999;
            position:fixed;
            width:60px;
            height:60px;
            top:calc(100% / 2 - 30px);
            left:0px;
            background-color:#ffffff;
            border-top:1px solid #f18900;
            border-right:1px solid #f18900;
            border-bottom:1px solid #f18900;
            color:#FFF;
            border-top-right-radius:8px;
            border-bottom-right-radius:8px;
            text-align:center;
            box-shadow: 2px 2px 3px #999;
            cursor:pointer;
        }
        .tbi-my-float{
            margin-top:12px;
        }
    </style>
@endpush

@push('vue-scripts')
<script src="{{ asset('js/tbi-calculator.js') }}"></script>

    <script>
        var cid = '{{ config('website.unicid') }}';
        var tbi_box = document.getElementById('tbi_box');
        var tbi_btn_open = document.getElementById("btn_tbi");
        tbi_btn_open.onclick = function() {
            // showTbiBoxHtml(cid, {{ $tbi->getTpurcent() }}, '{{ $tbi->getParams()['tbi_zastrahovka_select'] }}', 0);
            tbi_box.style.display = "block";
        }
        function tbibuy(_comment, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbi_uslovia, _tbireklama){
            if (typeof(_tbi_uslovia) != 'undefined' && _tbi_uslovia != null && _tbi_uslovia.checked){
                if (typeof(_tbireklama) != 'undefined' && _tbireklama != null && _tbireklama.checked){
                    showTbibuyHtml(cid, _comment.value, _pogasitelni_vnoski_input.value, _zastrahovka_input.value, _parva_input.value, _mesecna_vnoska_input.value, _gpr_input.value, _tbireklama.value);
                }else{
                    showTbibuyHtml(cid, _comment.value, _pogasitelni_vnoski_input.value, _zastrahovka_input.value, _parva_input.value, _mesecna_vnoska_input.value, _gpr_input.value, 'No');
                }
            }else{
                alert('Моля съгласете се с обработката на личните Ви данни за да преминете към попълване на данни за клиента!');
            }
        }
        function tbisend(_name, _egn, _phone, _email, _address, _address2, _comment, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbireklama){
            showTbisendHtml(cid, _name, _egn, _phone, _email, _address, _address2, _comment, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbireklama);
        }
        function tbibuy_back(){
            showTbiBoxHtml(cid, {{ $tbi->getTpurcent() }}, '{{ $tbi->getParams()['tbi_zastrahovka_select'] }}', 0);
        }
        function showTbiBoxHtml(param, _vnoski, _zastrahovka, _parva) {
            // if (param.length == 0) {
            //     document.getElementById("tbi_body").innerHTML = "";
            //     return;
            // } else {
            //     var xmlhttp = new XMLHttpRequest();
            //     xmlhttp.onreadystatechange = function() {
            //         if (this.readyState == 4 && this.status == 200) {
            //             console.log(this.responseText);
            //             document.getElementById("tbi_body").innerHTML = this.responseText;
            //             document.getElementById("tbi_product_name").innerHTML = '{{ str_replace('"', '', str_replace("'", "", $item->name)) }}';
            //         }
            //     };
            //     var q = parseFloat('{{ $tbi->getProductQuantity() }}');
            //     if (isNaN(q) || (q == 0) || (q > 5)){
            //         q = 1;
            //     }
            //     var priceall = parseFloat('{{ $tbi->getPrice() }}') * q;
            //     var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;

            //     @if($tbi->getTheme() == 'style3.css')
            //     var urlto = 'tbi_css.php';
            //     @else
            //     @if($tbi->getTheme() == 'style4.css')
            //     var urlto = 'tbi_short.php';
            //     @else
            //     if (x <= 1024){
            //         var urlto = 'tbi_m.php';
            //     }else{
            //         var urlto = 'tbi_tab.php';
            //     }
            //     @endif
            //     @endif
            //     xmlhttp.open("GET", "https://tbibank.support/calculators/"+urlto+"?cid=" + param + "&is4m={{ $tbi->is4m }}&is4m_pv={{ $tbi->is4m_pv }}&is5m={{ $tbi->is5m }}&is5m_pv={{ $tbi->is5m_pv }}&is6m={{ $tbi->is6m }}&is6m_pv={{ $tbi->is6m_pv }}&is9m={{ $tbi->is9m }}&is9m_pv={{ $tbi->is9m_pv }}&is101={{ $tbi->getIs101() }}&is81={{ $tbi->getIs81() }}&is112={{ $tbi->getIs112() }}&is13={{ $tbi->getIs13() }}&isTaksa={{ $tbi->getIsTaksaString() }}&price_input="+priceall+"&pogasitelni_vnoski_input="+_vnoski+"&zastrahovka_input="+_zastrahovka+"&parva_input="+_parva+"&tbi_mod_version={{ $tbi->mod_version }}", true);
            //     xmlhttp.send();
            // }

        }
        function showTbibuyHtml(param, _comment, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbireklama) {
            if (param.length == 0) {
                document.getElementById("tbi_body").innerHTML = "";
                return;
            } else {
                document.getElementById("tbi_body").innerHTML = "";
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("tbi_body").innerHTML = this.responseText;
                        document.getElementById("tbi_product_name").innerHTML = 'Необходими данни за искане на стоков кредит';
                    }
                };
                var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
                @if($tbi->getTheme() == 'style3.css')
                var urlto = 'tbibuy_css.php';
                @else
                @if($tbi->getTheme() == 'style4.css')
                var urlto = 'tbibuy_short.php';
                @else
                if (x <= 1024){
                    var urlto = 'tbibuy_m.php';
                }else{
                    var urlto = 'tbibuy_tab.php';
                }
                @endif
                @endif
                xmlhttp.open("GET", "https://tbibank.support/calculators/"+urlto+"?cid="+param+"&comment="+_comment+"&pogasitelni_vnoski_input="+_pogasitelni_vnoski_input+"&zastrahovka_input="+_zastrahovka_input+"&parva_input="+_parva_input+"&mesecna_vnoska_input="+_mesecna_vnoska_input+"&gpr_input="+_gpr_input+"&tbireklama="+_tbireklama, true);
                xmlhttp.send();
            }
        }
        function showTbisendHtml(param, _name, _egn, _phone, _email, _address, _address2, _comment, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbireklama) {
            if (param.length == 0) {
                document.getElementById("tbi_body").innerHTML = "";
                return;
            } else {
                document.getElementById("tbi_body").innerHTML = "";
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("tbi_body").innerHTML = this.responseText;
                        document.getElementById("tbi_product_name").innerHTML = 'Изпращане на заявка за стоков кредит';
                    }
                };
                var _pq = parseFloat({{ $tbi->getProductQuantity() }});
                if (isNaN(_pq) || (_pq == 0) || (_pq > 5)){
                    _pq = 1;
                }
                var price1 = parseFloat('{{ $tbi->getPrice() }}');
                var priceall = price1 * _pq;
                var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
                @if($tbi->getTheme() == 'style3.css')
                var urlto = 'tbisend_css.php';
                @else
                @if($tbi->getTheme() == 'style4.css')
                var urlto = 'tbisend_short.php';
                @else
                if (x <= 1024) {
                    var urlto = 'tbisend_m.php';
                } else {
                    var urlto = 'tbisend.php';
                }
                @endif
                @endif
                xmlhttp.open("GET", "https://tbibank.support/calculators/"+urlto+"?cid="+param+"&name="+_name+"&egn="+_egn+"&phone="+_phone+"&email="+_email+"&address="+_address+"&address2="+_address2+"&comment="+_comment+"&product_id="+{{ $tbi->getItemId() }}+"&product_q="+_pq+"&products_name={{ $tbi->getItemName() }}&isTaksa={{ $tbi->getIsTaksaString() }}&price_input="+priceall+"&pogasitelni_vnoski_input="+_pogasitelni_vnoski_input+"&zastrahovka_input="+_zastrahovka_input+"&parva_input="+_parva_input+"&mesecna_vnoska_input="+_mesecna_vnoska_input+"&gpr_input="+_gpr_input+"&tbireklama="+_tbireklama, true);
                xmlhttp.send();
            }
        }
        function close_tbi_box(){
            document.getElementById("tbi_body").innerHTML = "";
            document.getElementById('tbi_box').style.display = "none";
        }
        function change_btn_tbicredit(){
            var uslovia = document.getElementById('uslovia');
            var buy_tbicredit = document.getElementById('buy_tbicredit');
            if (uslovia.checked){
                buy_tbicredit.disabled = false;
            }else{
                buy_tbicredit.disabled = true;
            }
        }
        function preizcisli_tbi(select_vnoski, select_zastrahovka, input_parva){
            showTbiBoxHtml(cid, select_vnoski.options[select_vnoski.selectedIndex].value, select_zastrahovka.options[select_zastrahovka.selectedIndex].value, input_parva.value);
        }
        function isNumberKey(evt){
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57)){
                return false;
            }
            return true;
        }
        function ispogoliamo(_price, _parva){
            if (parseInt(_price.value) < parseInt(_parva.value)){
                _parva.value = _parva.value.slice(0,-1);
                return false;
            }
            return true;
        }
        function cyrKey(_e){
            _e.value = _e.value.replace(/[a-zA-Z]*/, "");
        }
        function elementOnFocus(_e){
            _e.style.border="3px solid #e55a00";
        }
        function checkForm(_name, _egn, _phone, _email, _address, _address2, _comment, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbireklama) {
            var _test = true;
            if(_name.value == '') {
                _name.style.border="3px solid red";
                _test = false;
            }else{
                var re = /^[\w ]+$/;
                if(!re.test(_egn.value)) {
                    _egn.style.border="3px solid red";
                    _test = false;
                }else{
                    if(_phone.value == '') {
                        _phone.style.border="3px solid red";
                        _test = false;
                    }else{
                        if(_email.value == '') {
                            _email.style.border="3px solid red";
                            _test = false;
                        }else{
                            if(_address.value == '') {
                                _address.style.border="3px solid red";
                                _test = false;
                            }else{
                                if(_address2.value == '') {
                                    _address2.style.border="3px solid red";
                                    _test = false;
                                }
                            }
                        }
                    }
                }
            }
            if (_test){
                tbisend(_name.value, _egn.value, _phone.value, _email.value, _address.value, _address2.value, _comment.value, _pogasitelni_vnoski_input, _zastrahovka_input, _parva_input, _mesecna_vnoska_input, _gpr_input, _tbireklama);
            }
        }
    </script>
    <script type="application/javascript">
        function tbiChangeContainer(){
            var tbi_label_container = document.getElementsByClassName("tbi-label-container")[0];
            if (tbi_label_container.style.visibility == 'visible'){
                tbi_label_container.style.visibility = 'hidden';
                tbi_label_container.style.opacity = 0;
                tbi_label_container.style.transition = 'visibility 0s, opacity 0.5s ease';
            }else{
                tbi_label_container.style.visibility = 'visible';
                tbi_label_container.style.opacity = 1;
            }
        }
    </script>
@endpush
