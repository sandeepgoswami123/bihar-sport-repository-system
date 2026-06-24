<!-- International Phone Input Component -->
<div class="phone-input-container">
    <label class="form-label fw-semibold">{{ $label ?? 'Phone Number' }}</label>
    <div class="input-group">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle country-selector" type="button" data-bs-toggle="dropdown">
                <span class="flag-icon" id="selected-flag">🇮🇳</span>
                <span class="country-code" id="selected-code">+91</span>
            </button>
            <ul class="dropdown-menu country-dropdown">
                <li><input type="text" class="form-control country-search" placeholder="Search countries..."></li>
                <div class="country-list">
                    <li><a class="dropdown-item country-option" data-code="+93" data-flag="🇦🇫" data-country="Afghanistan">🇦🇫 Afghanistan (+93)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+355" data-flag="🇦🇱" data-country="Albania">🇦🇱 Albania (+355)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+213" data-flag="🇩🇿" data-country="Algeria">🇩🇿 Algeria (+213)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1684" data-flag="🇦🇸" data-country="American Samoa">🇦🇸 American Samoa (+1684)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+376" data-flag="🇦🇩" data-country="Andorra">🇦🇩 Andorra (+376)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+244" data-flag="🇦🇴" data-country="Angola">🇦🇴 Angola (+244)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1264" data-flag="🇦🇮" data-country="Anguilla">🇦🇮 Anguilla (+1264)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1268" data-flag="🇦🇬" data-country="Antigua and Barbuda">🇦🇬 Antigua and Barbuda (+1268)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+54" data-flag="🇦🇷" data-country="Argentina">🇦🇷 Argentina (+54)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+374" data-flag="🇦🇲" data-country="Armenia">🇦🇲 Armenia (+374)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+297" data-flag="🇦🇼" data-country="Aruba">🇦🇼 Aruba (+297)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+61" data-flag="🇦🇺" data-country="Australia">🇦🇺 Australia (+61)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+43" data-flag="🇦🇹" data-country="Austria">🇦🇹 Austria (+43)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+994" data-flag="🇦🇿" data-country="Azerbaijan">🇦🇿 Azerbaijan (+994)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1242" data-flag="🇧🇸" data-country="Bahamas">🇧🇸 Bahamas (+1242)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+973" data-flag="🇧🇭" data-country="Bahrain">🇧🇭 Bahrain (+973)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+880" data-flag="🇧🇩" data-country="Bangladesh">🇧🇩 Bangladesh (+880)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1246" data-flag="🇧🇧" data-country="Barbados">🇧🇧 Barbados (+1246)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+375" data-flag="🇧🇾" data-country="Belarus">🇧🇾 Belarus (+375)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+32" data-flag="🇧🇪" data-country="Belgium">🇧🇪 Belgium (+32)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+501" data-flag="🇧🇿" data-country="Belize">🇧🇿 Belize (+501)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+229" data-flag="🇧🇯" data-country="Benin">🇧🇯 Benin (+229)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1441" data-flag="🇧🇲" data-country="Bermuda">🇧🇲 Bermuda (+1441)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+975" data-flag="🇧🇹" data-country="Bhutan">🇧🇹 Bhutan (+975)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+591" data-flag="🇧🇴" data-country="Bolivia">🇧🇴 Bolivia (+591)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+387" data-flag="🇧🇦" data-country="Bosnia and Herzegovina">🇧🇦 Bosnia and Herzegovina (+387)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+267" data-flag="🇧🇼" data-country="Botswana">🇧🇼 Botswana (+267)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+55" data-flag="🇧🇷" data-country="Brazil">🇧🇷 Brazil (+55)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1284" data-flag="🇻🇬" data-country="British Virgin Islands">🇻🇬 British Virgin Islands (+1284)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+673" data-flag="🇧🇳" data-country="Brunei">🇧🇳 Brunei (+673)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+359" data-flag="🇧🇬" data-country="Bulgaria">🇧🇬 Bulgaria (+359)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+226" data-flag="🇧🇫" data-country="Burkina Faso">🇧🇫 Burkina Faso (+226)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+257" data-flag="🇧🇮" data-country="Burundi">🇧🇮 Burundi (+257)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+855" data-flag="🇰🇭" data-country="Cambodia">🇰🇭 Cambodia (+855)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+237" data-flag="🇨🇲" data-country="Cameroon">🇨🇲 Cameroon (+237)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1" data-flag="🇨🇦" data-country="Canada">🇨🇦 Canada (+1)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+238" data-flag="🇨🇻" data-country="Cape Verde">🇨🇻 Cape Verde (+238)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1345" data-flag="🇰🇾" data-country="Cayman Islands">🇰🇾 Cayman Islands (+1345)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+236" data-flag="🇨🇫" data-country="Central African Republic">🇨🇫 Central African Republic (+236)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+235" data-flag="🇹🇩" data-country="Chad">🇹🇩 Chad (+235)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+56" data-flag="🇨🇱" data-country="Chile">🇨🇱 Chile (+56)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+86" data-flag="🇨🇳" data-country="China">🇨🇳 China (+86)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+57" data-flag="🇨🇴" data-country="Colombia">🇨🇴 Colombia (+57)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+269" data-flag="🇰🇲" data-country="Comoros">🇰🇲 Comoros (+269)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+682" data-flag="🇨🇰" data-country="Cook Islands">🇨🇰 Cook Islands (+682)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+506" data-flag="🇨🇷" data-country="Costa Rica">🇨🇷 Costa Rica (+506)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+385" data-flag="🇭🇷" data-country="Croatia">🇭🇷 Croatia (+385)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+53" data-flag="🇨🇺" data-country="Cuba">🇨🇺 Cuba (+53)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+357" data-flag="🇨🇾" data-country="Cyprus">🇨🇾 Cyprus (+357)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+420" data-flag="🇨🇿" data-country="Czech Republic">🇨🇿 Czech Republic (+420)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+243" data-flag="🇨🇩" data-country="Democratic Republic of the Congo">🇨🇩 Democratic Republic of the Congo (+243)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+45" data-flag="🇩🇰" data-country="Denmark">🇩🇰 Denmark (+45)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+253" data-flag="🇩🇯" data-country="Djibouti">🇩🇯 Djibouti (+253)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1767" data-flag="🇩🇲" data-country="Dominica">🇩🇲 Dominica (+1767)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1809" data-flag="🇩🇴" data-country="Dominican Republic">🇩🇴 Dominican Republic (+1809)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+593" data-flag="🇪🇨" data-country="Ecuador">🇪🇨 Ecuador (+593)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+20" data-flag="🇪🇬" data-country="Egypt">🇪🇬 Egypt (+20)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+503" data-flag="🇸🇻" data-country="El Salvador">🇸🇻 El Salvador (+503)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+240" data-flag="🇬🇶" data-country="Equatorial Guinea">🇬🇶 Equatorial Guinea (+240)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+291" data-flag="🇪🇷" data-country="Eritrea">🇪🇷 Eritrea (+291)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+372" data-flag="🇪🇪" data-country="Estonia">🇪🇪 Estonia (+372)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+251" data-flag="🇪🇹" data-country="Ethiopia">🇪🇹 Ethiopia (+251)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+500" data-flag="🇫🇰" data-country="Falkland Islands">🇫🇰 Falkland Islands (+500)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+298" data-flag="🇫🇴" data-country="Faroe Islands">🇫🇴 Faroe Islands (+298)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+679" data-flag="🇫🇯" data-country="Fiji">🇫🇯 Fiji (+679)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+358" data-flag="🇫🇮" data-country="Finland">🇫🇮 Finland (+358)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+33" data-flag="🇫🇷" data-country="France">🇫🇷 France (+33)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+594" data-flag="🇬🇫" data-country="French Guiana">🇬🇫 French Guiana (+594)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+689" data-flag="🇵🇫" data-country="French Polynesia">🇵🇫 French Polynesia (+689)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+241" data-flag="🇬🇦" data-country="Gabon">🇬🇦 Gabon (+241)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+220" data-flag="🇬🇲" data-country="Gambia">🇬🇲 Gambia (+220)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+995" data-flag="🇬🇪" data-country="Georgia">🇬🇪 Georgia (+995)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+49" data-flag="🇩🇪" data-country="Germany">🇩🇪 Germany (+49)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+233" data-flag="🇬🇭" data-country="Ghana">🇬🇭 Ghana (+233)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+350" data-flag="🇬🇮" data-country="Gibraltar">🇬🇮 Gibraltar (+350)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+30" data-flag="🇬🇷" data-country="Greece">🇬🇷 Greece (+30)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+299" data-flag="🇬🇱" data-country="Greenland">🇬🇱 Greenland (+299)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1473" data-flag="🇬🇩" data-country="Grenada">🇬🇩 Grenada (+1473)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+590" data-flag="🇬🇵" data-country="Guadeloupe">🇬🇵 Guadeloupe (+590)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1671" data-flag="🇬🇺" data-country="Guam">🇬🇺 Guam (+1671)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+502" data-flag="🇬🇹" data-country="Guatemala">🇬🇹 Guatemala (+502)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+224" data-flag="🇬🇳" data-country="Guinea">🇬🇳 Guinea (+224)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+245" data-flag="🇬🇼" data-country="Guinea-Bissau">🇬🇼 Guinea-Bissau (+245)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+592" data-flag="🇬🇾" data-country="Guyana">🇬🇾 Guyana (+592)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+509" data-flag="🇭🇹" data-country="Haiti">🇭🇹 Haiti (+509)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+504" data-flag="🇭🇳" data-country="Honduras">🇭🇳 Honduras (+504)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+852" data-flag="🇭🇰" data-country="Hong Kong">🇭🇰 Hong Kong (+852)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+36" data-flag="🇭🇺" data-country="Hungary">🇭🇺 Hungary (+36)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+354" data-flag="🇮🇸" data-country="Iceland">🇮🇸 Iceland (+354)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+91" data-flag="🇮🇳" data-country="India">🇮🇳 India (+91)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+62" data-flag="🇮🇩" data-country="Indonesia">🇮🇩 Indonesia (+62)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+98" data-flag="🇮🇷" data-country="Iran">🇮🇷 Iran (+98)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+964" data-flag="🇮🇶" data-country="Iraq">🇮🇶 Iraq (+964)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+353" data-flag="🇮🇪" data-country="Ireland">🇮🇪 Ireland (+353)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+972" data-flag="🇮🇱" data-country="Israel">🇮🇱 Israel (+972)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+39" data-flag="🇮🇹" data-country="Italy">🇮🇹 Italy (+39)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+225" data-flag="🇨🇮" data-country="Ivory Coast">🇨🇮 Ivory Coast (+225)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1876" data-flag="🇯🇲" data-country="Jamaica">🇯🇲 Jamaica (+1876)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+81" data-flag="🇯🇵" data-country="Japan">🇯🇵 Japan (+81)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+962" data-flag="🇯🇴" data-country="Jordan">🇯🇴 Jordan (+962)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+7" data-flag="🇰🇿" data-country="Kazakhstan">🇰🇿 Kazakhstan (+7)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+254" data-flag="🇰🇪" data-country="Kenya">🇰🇪 Kenya (+254)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+686" data-flag="🇰🇮" data-country="Kiribati">🇰🇮 Kiribati (+686)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+965" data-flag="🇰🇼" data-country="Kuwait">🇰🇼 Kuwait (+965)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+996" data-flag="🇰🇬" data-country="Kyrgyzstan">🇰🇬 Kyrgyzstan (+996)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+856" data-flag="🇱🇦" data-country="Laos">🇱🇦 Laos (+856)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+371" data-flag="🇱🇻" data-country="Latvia">🇱🇻 Latvia (+371)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+961" data-flag="🇱🇧" data-country="Lebanon">🇱🇧 Lebanon (+961)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+266" data-flag="🇱🇸" data-country="Lesotho">🇱🇸 Lesotho (+266)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+231" data-flag="🇱🇷" data-country="Liberia">🇱🇷 Liberia (+231)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+218" data-flag="🇱🇾" data-country="Libya">🇱🇾 Libya (+218)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+423" data-flag="🇱🇮" data-country="Liechtenstein">🇱🇮 Liechtenstein (+423)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+370" data-flag="🇱🇹" data-country="Lithuania">🇱🇹 Lithuania (+370)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+352" data-flag="🇱🇺" data-country="Luxembourg">🇱🇺 Luxembourg (+352)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+853" data-flag="🇲🇴" data-country="Macau">🇲🇴 Macau (+853)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+389" data-flag="🇲🇰" data-country="Macedonia">🇲🇰 Macedonia (+389)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+261" data-flag="🇲🇬" data-country="Madagascar">🇲🇬 Madagascar (+261)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+265" data-flag="🇲🇼" data-country="Malawi">🇲🇼 Malawi (+265)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+60" data-flag="🇲🇾" data-country="Malaysia">🇲🇾 Malaysia (+60)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+960" data-flag="🇲🇻" data-country="Maldives">🇲🇻 Maldives (+960)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+223" data-flag="🇲🇱" data-country="Mali">🇲🇱 Mali (+223)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+356" data-flag="🇲🇹" data-country="Malta">🇲🇹 Malta (+356)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+692" data-flag="🇲🇭" data-country="Marshall Islands">🇲🇭 Marshall Islands (+692)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+596" data-flag="🇲🇶" data-country="Martinique">🇲🇶 Martinique (+596)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+222" data-flag="🇲🇷" data-country="Mauritania">🇲🇷 Mauritania (+222)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+230" data-flag="🇲🇺" data-country="Mauritius">🇲🇺 Mauritius (+230)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+262" data-flag="🇾🇹" data-country="Mayotte">🇾🇹 Mayotte (+262)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+52" data-flag="🇲🇽" data-country="Mexico">🇲🇽 Mexico (+52)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+691" data-flag="🇫🇲" data-country="Micronesia">🇫🇲 Micronesia (+691)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+373" data-flag="🇲🇩" data-country="Moldova">🇲🇩 Moldova (+373)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+377" data-flag="🇲🇨" data-country="Monaco">🇲🇨 Monaco (+377)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+976" data-flag="🇲🇳" data-country="Mongolia">🇲🇳 Mongolia (+976)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+382" data-flag="🇲🇪" data-country="Montenegro">🇲🇪 Montenegro (+382)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1664" data-flag="🇲🇸" data-country="Montserrat">🇲🇸 Montserrat (+1664)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+212" data-flag="🇲🇦" data-country="Morocco">🇲🇦 Morocco (+212)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+258" data-flag="🇲🇿" data-country="Mozambique">🇲🇿 Mozambique (+258)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+95" data-flag="🇲🇲" data-country="Myanmar">🇲🇲 Myanmar (+95)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+264" data-flag="🇳🇦" data-country="Namibia">🇳🇦 Namibia (+264)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+674" data-flag="🇳🇷" data-country="Nauru">🇳🇷 Nauru (+674)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+977" data-flag="🇳🇵" data-country="Nepal">🇳🇵 Nepal (+977)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+31" data-flag="🇳🇱" data-country="Netherlands">🇳🇱 Netherlands (+31)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+687" data-flag="🇳🇨" data-country="New Caledonia">🇳🇨 New Caledonia (+687)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+64" data-flag="🇳🇿" data-country="New Zealand">🇳🇿 New Zealand (+64)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+505" data-flag="🇳🇮" data-country="Nicaragua">🇳🇮 Nicaragua (+505)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+227" data-flag="🇳🇪" data-country="Niger">🇳🇪 Niger (+227)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+234" data-flag="🇳🇬" data-country="Nigeria">🇳🇬 Nigeria (+234)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+683" data-flag="🇳🇺" data-country="Niue">🇳🇺 Niue (+683)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+850" data-flag="🇰🇵" data-country="North Korea">🇰🇵 North Korea (+850)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1670" data-flag="🇲🇵" data-country="Northern Mariana Islands">🇲🇵 Northern Mariana Islands (+1670)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+47" data-flag="🇳🇴" data-country="Norway">🇳🇴 Norway (+47)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+968" data-flag="🇴🇲" data-country="Oman">🇴🇲 Oman (+968)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+92" data-flag="🇵🇰" data-country="Pakistan">🇵🇰 Pakistan (+92)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+680" data-flag="🇵🇼" data-country="Palau">🇵🇼 Palau (+680)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+970" data-flag="🇵🇸" data-country="Palestine">🇵🇸 Palestine (+970)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+507" data-flag="🇵🇦" data-country="Panama">🇵🇦 Panama (+507)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+675" data-flag="🇵🇬" data-country="Papua New Guinea">🇵🇬 Papua New Guinea (+675)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+595" data-flag="🇵🇾" data-country="Paraguay">🇵🇾 Paraguay (+595)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+51" data-flag="🇵🇪" data-country="Peru">🇵🇪 Peru (+51)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+63" data-flag="🇵🇭" data-country="Philippines">🇵🇭 Philippines (+63)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+48" data-flag="🇵🇱" data-country="Poland">🇵🇱 Poland (+48)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+351" data-flag="🇵🇹" data-country="Portugal">🇵🇹 Portugal (+351)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1787" data-flag="🇵🇷" data-country="Puerto Rico">🇵🇷 Puerto Rico (+1787)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+974" data-flag="🇶🇦" data-country="Qatar">🇶🇦 Qatar (+974)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+242" data-flag="🇨🇬" data-country="Republic of the Congo">🇨🇬 Republic of the Congo (+242)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+262" data-flag="🇷🇪" data-country="Reunion">🇷🇪 Reunion (+262)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+40" data-flag="🇷🇴" data-country="Romania">🇷🇴 Romania (+40)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+7" data-flag="🇷🇺" data-country="Russia">🇷🇺 Russia (+7)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+250" data-flag="🇷🇼" data-country="Rwanda">🇷🇼 Rwanda (+250)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+290" data-flag="🇸🇭" data-country="Saint Helena">🇸🇭 Saint Helena (+290)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1869" data-flag="🇰🇳" data-country="Saint Kitts and Nevis">🇰🇳 Saint Kitts and Nevis (+1869)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1758" data-flag="🇱🇨" data-country="Saint Lucia">🇱🇨 Saint Lucia (+1758)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+508" data-flag="🇵🇲" data-country="Saint Pierre and Miquelon">🇵🇲 Saint Pierre and Miquelon (+508)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1784" data-flag="🇻🇨" data-country="Saint Vincent and the Grenadines">🇻🇨 Saint Vincent and the Grenadines (+1784)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+685" data-flag="🇼🇸" data-country="Samoa">🇼🇸 Samoa (+685)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+378" data-flag="🇸🇲" data-country="San Marino">🇸🇲 San Marino (+378)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+239" data-flag="🇸🇹" data-country="Sao Tome and Principe">🇸🇹 Sao Tome and Principe (+239)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+966" data-flag="🇸🇦" data-country="Saudi Arabia">🇸🇦 Saudi Arabia (+966)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+221" data-flag="🇸🇳" data-country="Senegal">🇸🇳 Senegal (+221)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+381" data-flag="🇷🇸" data-country="Serbia">🇷🇸 Serbia (+381)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+248" data-flag="🇸🇨" data-country="Seychelles">🇸🇨 Seychelles (+248)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+232" data-flag="🇸🇱" data-country="Sierra Leone">🇸🇱 Sierra Leone (+232)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+65" data-flag="🇸🇬" data-country="Singapore">🇸🇬 Singapore (+65)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+421" data-flag="🇸🇰" data-country="Slovakia">🇸🇰 Slovakia (+421)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+386" data-flag="🇸🇮" data-country="Slovenia">🇸🇮 Slovenia (+386)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+677" data-flag="🇸🇧" data-country="Solomon Islands">🇸🇧 Solomon Islands (+677)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+252" data-flag="🇸🇴" data-country="Somalia">🇸🇴 Somalia (+252)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+27" data-flag="🇿🇦" data-country="South Africa">🇿🇦 South Africa (+27)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+82" data-flag="🇰🇷" data-country="South Korea">🇰🇷 South Korea (+82)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+211" data-flag="🇸🇸" data-country="South Sudan">🇸🇸 South Sudan (+211)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+34" data-flag="🇪🇸" data-country="Spain">🇪🇸 Spain (+34)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+94" data-flag="🇱🇰" data-country="Sri Lanka">🇱🇰 Sri Lanka (+94)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+249" data-flag="🇸🇩" data-country="Sudan">🇸🇩 Sudan (+249)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+597" data-flag="🇸🇷" data-country="Suriname">🇸🇷 Suriname (+597)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+268" data-flag="🇸🇿" data-country="Swaziland">🇸🇿 Swaziland (+268)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+46" data-flag="🇸🇪" data-country="Sweden">🇸🇪 Sweden (+46)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+41" data-flag="🇨🇭" data-country="Switzerland">🇨🇭 Switzerland (+41)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+963" data-flag="🇸🇾" data-country="Syria">🇸🇾 Syria (+963)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+886" data-flag="🇹🇼" data-country="Taiwan">🇹🇼 Taiwan (+886)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+992" data-flag="🇹🇯" data-country="Tajikistan">🇹🇯 Tajikistan (+992)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+255" data-flag="🇹🇿" data-country="Tanzania">🇹🇿 Tanzania (+255)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+66" data-flag="🇹🇭" data-country="Thailand">🇹🇭 Thailand (+66)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+228" data-flag="🇹🇬" data-country="Togo">🇹🇬 Togo (+228)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+690" data-flag="🇹🇰" data-country="Tokelau">🇹🇰 Tokelau (+690)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+676" data-flag="🇹🇴" data-country="Tonga">🇹🇴 Tonga (+676)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1868" data-flag="🇹🇹" data-country="Trinidad and Tobago">🇹🇹 Trinidad and Tobago (+1868)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+216" data-flag="🇹🇳" data-country="Tunisia">🇹🇳 Tunisia (+216)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+90" data-flag="🇹🇷" data-country="Turkey">🇹🇷 Turkey (+90)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+993" data-flag="🇹🇲" data-country="Turkmenistan">🇹🇲 Turkmenistan (+993)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1649" data-flag="🇹🇨" data-country="Turks and Caicos Islands">🇹🇨 Turks and Caicos Islands (+1649)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+688" data-flag="🇹🇻" data-country="Tuvalu">🇹🇻 Tuvalu (+688)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1340" data-flag="🇻🇮" data-country="U.S. Virgin Islands">🇻🇮 U.S. Virgin Islands (+1340)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+256" data-flag="🇺🇬" data-country="Uganda">🇺🇬 Uganda (+256)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+380" data-flag="🇺🇦" data-country="Ukraine">🇺🇦 Ukraine (+380)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+971" data-flag="🇦🇪" data-country="United Arab Emirates">🇦🇪 United Arab Emirates (+971)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+44" data-flag="🇬🇧" data-country="United Kingdom">🇬🇧 United Kingdom (+44)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+1" data-flag="🇺🇸" data-country="United States">🇺🇸 United States (+1)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+598" data-flag="🇺🇾" data-country="Uruguay">🇺🇾 Uruguay (+598)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+998" data-flag="🇺🇿" data-country="Uzbekistan">🇺🇿 Uzbekistan (+998)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+678" data-flag="🇻🇺" data-country="Vanuatu">🇻🇺 Vanuatu (+678)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+379" data-flag="🇻🇦" data-country="Vatican">🇻🇦 Vatican (+379)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+58" data-flag="🇻🇪" data-country="Venezuela">🇻🇪 Venezuela (+58)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+84" data-flag="🇻🇳" data-country="Vietnam">🇻🇳 Vietnam (+84)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+681" data-flag="🇼🇫" data-country="Wallis and Futuna">🇼🇫 Wallis and Futuna (+681)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+212" data-flag="🇪🇭" data-country="Western Sahara">🇪🇭 Western Sahara (+212)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+967" data-flag="🇾🇪" data-country="Yemen">🇾🇪 Yemen (+967)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+260" data-flag="🇿🇲" data-country="Zambia">🇿🇲 Zambia (+260)</a></li>
                    <li><a class="dropdown-item country-option" data-code="+263" data-flag="🇿🇼" data-country="Zimbabwe">🇿🇼 Zimbabwe (+263)</a></li>
                </div>
            </ul>
        </div>
        <input type="tel" 
               class="form-control phone-number-input {{ $class ?? '' }}" 
               name="{{ $name ?? 'phone' }}" 
               id="{{ $id ?? 'phone' }}"
               value="{{ $value ?? '' }}" 
               placeholder="{{ $placeholder ?? 'Enter phone number' }}"
               {{ $required ?? false ? 'required' : '' }}>
        <input type="hidden" name="{{ $name ?? 'phone' }}_full" id="{{ $id ?? 'phone' }}_full" value="{{ $value ?? '' }}">
    </div>
    @if($errors && $errors->has($name ?? 'phone'))
        <div class="invalid-feedback d-block">{{ $errors->first($name ?? 'phone') }}</div>
    @endif
    <small class="text-muted">{{ $help ?? 'Enter your phone number with country code' }}</small>
</div>

<style>
.phone-input-container .country-selector {
    border-right: 0;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    min-width: 100px;
}

.phone-input-container .phone-number-input {
    border-left: 0;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.phone-input-container .country-dropdown {
    max-height: 300px;
    overflow-y: auto;
    min-width: 250px;
}

.phone-input-container .country-search {
    border: none;
    border-bottom: 1px solid #dee2e6;
    border-radius: 0;
    margin-bottom: 5px;
}

.phone-input-container .country-option {
    padding: 8px 16px;
    cursor: pointer;
}

.phone-input-container .country-option:hover {
    background-color: #f8f9fa;
}

.phone-input-container .flag-icon {
    font-size: 1.2em;
    margin-right: 5px;
}

.phone-input-container .country-code {
    font-weight: 500;
}

@media (max-width: 768px) {
    .phone-input-container .country-selector {
        min-width: 80px;
        font-size: 0.9rem;
    }
    
    .phone-input-container .country-dropdown {
        min-width: 200px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneContainer = document.querySelector('.phone-input-container');
    if (!phoneContainer) return;
    
    const countryOptions = phoneContainer.querySelectorAll('.country-option');
    const selectedFlag = phoneContainer.querySelector('#selected-flag');
    const selectedCode = phoneContainer.querySelector('#selected-code');
    const phoneInput = phoneContainer.querySelector('.phone-number-input');
    const hiddenInput = phoneContainer.querySelector('input[type="hidden"]');
    const searchInput = phoneContainer.querySelector('.country-search');
    
    // Initialize with existing value - parse if it contains country code
    if (phoneInput.value && phoneInput.value.trim()) {
        const existingValue = phoneInput.value.trim();

        
        // If value starts with +, try to extract country code and number
        if (existingValue.startsWith('+')) {
            // Find the longest matching country code
            let bestMatch = null;
            let bestMatchLength = 0;
            
            countryOptions.forEach(option => {
                const code = option.dataset.code;
                if (existingValue.startsWith(code)) {
                    const remainingDigits = existingValue.substring(code.length);
                    // Check if remaining part is all digits and reasonable length
                    if (/^\d{7,15}$/.test(remainingDigits) && code.length > bestMatchLength) {
                        bestMatch = {
                            code: code,
                            number: remainingDigits,
                            flag: option.dataset.flag,
                            country: option.dataset.country
                        };
                        bestMatchLength = code.length;

                    }
                    // Special case: prefer US for +1 numbers with 10 digits
                    else if (code === '+1' && /^\d{10}$/.test(remainingDigits) && option.dataset.country === 'United States') {
                        bestMatch = {
                            code: code,
                            number: remainingDigits,
                            flag: option.dataset.flag,
                            country: option.dataset.country
                        };
                        bestMatchLength = code.length;

                    }
                }
            });
            
            if (bestMatch) {

                selectedCode.textContent = bestMatch.code;
                selectedFlag.textContent = bestMatch.flag;
                phoneInput.value = bestMatch.number;
            } else {
                // If no match found, keep the original value and use default country

            }
        }
        updateHiddenInput();
    }
    
    // Country selection
    countryOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            const code = this.dataset.code;
            const flag = this.dataset.flag;
            
            selectedFlag.textContent = flag;
            selectedCode.textContent = code;
            
            // Clear phone input when country changes
            phoneInput.value = '';
            phoneInput.setCustomValidity('');
            
            // Update placeholder based on country
            const rule = countryRules[code];
            if (rule) {
                phoneInput.placeholder = `Enter ${rule.length}-digit ${rule.name} number`;
            } else {
                phoneInput.placeholder = 'Enter phone number';
            }
            
            updateHiddenInput();
            phoneInput.focus();
        });
    });
    
    // Country validation rules
    const countryRules = {
        '+1': {length: 10, pattern: /^[2-9]\d{2}[2-9]\d{6}$/, name: 'US/Canada'},
        '+91': {length: 10, pattern: /^[6-9]\d{9}$/, name: 'India'},
        '+44': {length: 10, pattern: /^7\d{9}$/, name: 'UK'},
        '+86': {length: 11, pattern: /^1[3-9]\d{9}$/, name: 'China'},
        '+81': {length: 10, pattern: /^[789]0\d{8}$/, name: 'Japan'},
        '+49': {length: 11, pattern: /^1[5-7]\d{9}$/, name: 'Germany'},
        '+33': {length: 9, pattern: /^[67]\d{8}$/, name: 'France'},
        '+39': {length: 10, pattern: /^3\d{9}$/, name: 'Italy'},
        '+34': {length: 9, pattern: /^[67]\d{8}$/, name: 'Spain'},
        '+7': {length: 10, pattern: /^9\d{9}$/, name: 'Russia'},
        '+55': {length: 11, pattern: /^[1-9]\d{10}$/, name: 'Brazil'},
        '+52': {length: 10, pattern: /^[1-9]\d{9}$/, name: 'Mexico'},
        '+61': {length: 9, pattern: /^4\d{8}$/, name: 'Australia'},
        '+82': {length: 10, pattern: /^1[0-9]\d{8}$/, name: 'South Korea'},
        '+92': {length: 10, pattern: /^3\d{9}$/, name: 'Pakistan'},
        '+880': {length: 10, pattern: /^1[3-9]\d{8}$/, name: 'Bangladesh'},
        '+94': {length: 9, pattern: /^7\d{8}$/, name: 'Sri Lanka'},
        '+60': {length: 10, pattern: /^1[0-9]\d{8}$/, name: 'Malaysia'},
        '+65': {length: 8, pattern: /^[89]\d{7}$/, name: 'Singapore'},
        '+66': {length: 9, pattern: /^[689]\d{8}$/, name: 'Thailand'},
        '+84': {length: 9, pattern: /^[3589]\d{8}$/, name: 'Vietnam'},
        '+62': {length: 11, pattern: /^8\d{10}$/, name: 'Indonesia'},
        '+63': {length: 10, pattern: /^9\d{9}$/, name: 'Philippines'},
        '+27': {length: 9, pattern: /^[67]\d{8}$/, name: 'South Africa'},
        '+234': {length: 10, pattern: /^[789]\d{9}$/, name: 'Nigeria'},
        '+254': {length: 9, pattern: /^7\d{8}$/, name: 'Kenya'},
        '+20': {length: 10, pattern: /^1[0-9]\d{8}$/, name: 'Egypt'},
        '+971': {length: 9, pattern: /^5\d{8}$/, name: 'UAE'},
        '+966': {length: 9, pattern: /^5\d{8}$/, name: 'Saudi Arabia'},
        '+90': {length: 10, pattern: /^5\d{9}$/, name: 'Turkey'}
    };

    // Phone number input
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/[^0-9]/g, '');
        
        // Remove country code if present at start
        const currentCode = selectedCode.textContent.replace('+', '');
        if (value.startsWith(currentCode)) {
            value = value.substring(currentCode.length);
        }
        
        const countryCode = selectedCode.textContent;
        const rule = countryRules[countryCode];
        
        if (rule) {
            // Limit length based on country rule
            if (value.length > rule.length) {
                value = value.substring(0, rule.length);
            }
            
            // Validate based on country pattern
            if (value.length > 0) {
                if (value.length < rule.length) {
                    this.setCustomValidity(`${rule.name} mobile number must be exactly ${rule.length} digits`);
                } else if (!rule.pattern.test(value)) {
                    this.setCustomValidity(`Invalid ${rule.name} mobile number format`);
                } else {
                    this.setCustomValidity('');
                }
            } else {
                this.setCustomValidity('');
            }
        } else {
            // For unsupported countries, use generic validation
            const maxLength = 15 - selectedCode.textContent.length;
            if (value.length > maxLength) {
                value = value.substring(0, maxLength);
            }
            this.setCustomValidity('');
        }
        
        this.value = value;
        updateHiddenInput();
    });
    
    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        countryOptions.forEach(option => {
            const country = option.dataset.country.toLowerCase();
            const code = option.dataset.code.toLowerCase();
            if (country.includes(searchTerm) || code.includes(searchTerm)) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
    });
    
    function updateHiddenInput() {
        const countryCode = selectedCode.textContent;
        const phoneNumber = phoneInput.value;
        const fullNumber = phoneNumber ? countryCode + phoneNumber : '';
        

        
        // Ensure total length doesn't exceed 15 characters
        if (fullNumber.length <= 15) {
            hiddenInput.value = fullNumber;
            phoneInput.setAttribute('data-full-number', fullNumber);
        }
    }
    
    // Form submission handler
    const form = phoneContainer.closest('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Ensure the full number is set before submission
            updateHiddenInput();
            
            // Validate phone number length
            if (hiddenInput.value && hiddenInput.value.length > 15) {
                e.preventDefault();
                alert('Phone number is too long. Maximum 15 characters allowed.');
                return false;
            }
            
            // Validate based on country rules
            const countryCode = selectedCode.textContent;
            const rule = countryRules[countryCode];
            
            if (rule) {
                const phoneNumber = phoneInput.value;
                if (!phoneNumber || phoneNumber.length !== rule.length) {
                    e.preventDefault();
                    alert(`Please enter a valid ${rule.length}-digit ${rule.name} mobile number.`);
                    phoneInput.focus();
                    return false;
                }
                if (!rule.pattern.test(phoneNumber)) {
                    e.preventDefault();
                    alert(`Invalid ${rule.name} mobile number format.`);
                    phoneInput.focus();
                    return false;
                }
            } else {
                // Generic validation for unsupported countries
                const phoneNumber = phoneInput.value;
                if (!phoneNumber || phoneNumber.length < 7 || phoneNumber.length > 15) {
                    e.preventDefault();
                    alert('Please enter a valid mobile number (7-15 digits).');
                    phoneInput.focus();
                    return false;
                }
            }
            
            // Set the main input value to full number for backend
            if (hiddenInput.value) {
                phoneInput.value = hiddenInput.value;
            }
        });
    }
});
</script>