<?php

namespace App\Services;

class PhoneValidationService
{
    private static $countryRules = [
        // Major countries with specific validation
        '+1' => ['length' => 10, 'pattern' => '/^[2-9]\d{2}[2-9]\d{6}$/', 'name' => 'US/Canada'],
        '+91' => ['length' => 10, 'pattern' => '/^[6-9]\d{9}$/', 'name' => 'India'],
        '+44' => ['length' => 10, 'pattern' => '/^7\d{9}$/', 'name' => 'UK'],
        '+86' => ['length' => 11, 'pattern' => '/^1[3-9]\d{9}$/', 'name' => 'China'],
        '+81' => ['length' => 10, 'pattern' => '/^[789]0\d{8}$/', 'name' => 'Japan'],
        '+49' => ['length' => 11, 'pattern' => '/^1[5-7]\d{9}$/', 'name' => 'Germany'],
        '+33' => ['length' => 9, 'pattern' => '/^[67]\d{8}$/', 'name' => 'France'],
        '+39' => ['length' => 10, 'pattern' => '/^3\d{9}$/', 'name' => 'Italy'],
        '+34' => ['length' => 9, 'pattern' => '/^[67]\d{8}$/', 'name' => 'Spain'],
        '+7' => ['length' => 10, 'pattern' => '/^9\d{9}$/', 'name' => 'Russia'],
        '+55' => ['length' => 11, 'pattern' => '/^[1-9]\d{10}$/', 'name' => 'Brazil'],
        '+52' => ['length' => 10, 'pattern' => '/^[1-9]\d{9}$/', 'name' => 'Mexico'],
        '+61' => ['length' => 9, 'pattern' => '/^4\d{8}$/', 'name' => 'Australia'],
        '+82' => ['length' => 10, 'pattern' => '/^1[0-9]\d{8}$/', 'name' => 'South Korea'],
        '+92' => ['length' => 10, 'pattern' => '/^3\d{9}$/', 'name' => 'Pakistan'],
        '+880' => ['length' => 10, 'pattern' => '/^1[3-9]\d{8}$/', 'name' => 'Bangladesh'],
        '+94' => ['length' => 9, 'pattern' => '/^7\d{8}$/', 'name' => 'Sri Lanka'],
        '+60' => ['length' => 10, 'pattern' => '/^1[0-9]\d{8}$/', 'name' => 'Malaysia'],
        '+65' => ['length' => 8, 'pattern' => '/^[89]\d{7}$/', 'name' => 'Singapore'],
        '+66' => ['length' => 9, 'pattern' => '/^[689]\d{8}$/', 'name' => 'Thailand'],
        '+84' => ['length' => 9, 'pattern' => '/^[3589]\d{8}$/', 'name' => 'Vietnam'],
        '+62' => ['length' => 11, 'pattern' => '/^8\d{10}$/', 'name' => 'Indonesia'],
        '+63' => ['length' => 10, 'pattern' => '/^9\d{9}$/', 'name' => 'Philippines'],
        '+27' => ['length' => 9, 'pattern' => '/^[67]\d{8}$/', 'name' => 'South Africa'],
        '+234' => ['length' => 10, 'pattern' => '/^[789]\d{9}$/', 'name' => 'Nigeria'],
        '+254' => ['length' => 9, 'pattern' => '/^7\d{8}$/', 'name' => 'Kenya'],
        '+20' => ['length' => 10, 'pattern' => '/^1[0-9]\d{8}$/', 'name' => 'Egypt'],
        '+971' => ['length' => 9, 'pattern' => '/^5\d{8}$/', 'name' => 'UAE'],
        '+966' => ['length' => 9, 'pattern' => '/^5\d{8}$/', 'name' => 'Saudi Arabia'],
        '+90' => ['length' => 10, 'pattern' => '/^5\d{9}$/', 'name' => 'Turkey'],
        
        // Additional countries with generic validation (7-15 digits)
        '+93' => ['length' => [9, 10], 'pattern' => '/^\d{9,10}$/', 'name' => 'Afghanistan'],
        '+355' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Albania'],
        '+213' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Algeria'],
        '+1684' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'American Samoa'],
        '+376' => ['length' => [6, 8], 'pattern' => '/^\d{6,8}$/', 'name' => 'Andorra'],
        '+244' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Angola'],
        '+1264' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Anguilla'],
        '+1268' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Antigua and Barbuda'],
        '+54' => ['length' => [10, 11], 'pattern' => '/^\d{10,11}$/', 'name' => 'Argentina'],
        '+374' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Armenia'],
        '+297' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Aruba'],
        '+43' => ['length' => [10, 11], 'pattern' => '/^\d{10,11}$/', 'name' => 'Austria'],
        '+994' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Azerbaijan'],
        '+1242' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Bahamas'],
        '+973' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Bahrain'],
        '+1246' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Barbados'],
        '+375' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Belarus'],
        '+32' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Belgium'],
        '+501' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Belize'],
        '+229' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Benin'],
        '+1441' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Bermuda'],
        '+975' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Bhutan'],
        '+591' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Bolivia'],
        '+387' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Bosnia and Herzegovina'],
        '+267' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Botswana'],
        '+1284' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'British Virgin Islands'],
        '+673' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Brunei'],
        '+359' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Bulgaria'],
        '+226' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Burkina Faso'],
        '+257' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Burundi'],
        '+855' => ['length' => [8, 9], 'pattern' => '/^\d{8,9}$/', 'name' => 'Cambodia'],
        '+237' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Cameroon'],
        '+238' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Cape Verde'],
        '+1345' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Cayman Islands'],
        '+236' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Central African Republic'],
        '+235' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Chad'],
        '+56' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Chile'],
        '+57' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Colombia'],
        '+269' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Comoros'],
        '+682' => ['length' => 5, 'pattern' => '/^\d{5}$/', 'name' => 'Cook Islands'],
        '+506' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Costa Rica'],
        '+385' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Croatia'],
        '+53' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Cuba'],
        '+357' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Cyprus'],
        '+420' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Czech Republic'],
        '+243' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Democratic Republic of the Congo'],
        '+45' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Denmark'],
        '+253' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Djibouti'],
        '+1767' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Dominica'],
        '+1809' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Dominican Republic'],
        '+593' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Ecuador'],
        '+503' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'El Salvador'],
        '+240' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Equatorial Guinea'],
        '+291' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Eritrea'],
        '+372' => ['length' => [7, 8], 'pattern' => '/^\d{7,8}$/', 'name' => 'Estonia'],
        '+251' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Ethiopia'],
        '+500' => ['length' => 5, 'pattern' => '/^\d{5}$/', 'name' => 'Falkland Islands'],
        '+298' => ['length' => 6, 'pattern' => '/^\d{6}$/', 'name' => 'Faroe Islands'],
        '+679' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Fiji'],
        '+358' => ['length' => [9, 10], 'pattern' => '/^\d{9,10}$/', 'name' => 'Finland'],
        '+594' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'French Guiana'],
        '+689' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'French Polynesia'],
        '+241' => ['length' => [7, 8], 'pattern' => '/^\d{7,8}$/', 'name' => 'Gabon'],
        '+220' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Gambia'],
        '+995' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Georgia'],
        '+233' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Ghana'],
        '+350' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Gibraltar'],
        '+30' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Greece'],
        '+299' => ['length' => 6, 'pattern' => '/^\d{6}$/', 'name' => 'Greenland'],
        '+1473' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Grenada'],
        '+590' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Guadeloupe'],
        '+1671' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Guam'],
        '+502' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Guatemala'],
        '+224' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Guinea'],
        '+245' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Guinea-Bissau'],
        '+592' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Guyana'],
        '+509' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Haiti'],
        '+504' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Honduras'],
        '+852' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Hong Kong'],
        '+36' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Hungary'],
        '+354' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Iceland'],
        '+98' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Iran'],
        '+964' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Iraq'],
        '+353' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Ireland'],
        '+972' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Israel'],
        '+225' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Ivory Coast'],
        '+1876' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Jamaica'],
        '+962' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Jordan'],
        '+686' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Kiribati'],
        '+965' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Kuwait'],
        '+996' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Kyrgyzstan'],
        '+856' => ['length' => [8, 10], 'pattern' => '/^\d{8,10}$/', 'name' => 'Laos'],
        '+371' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Latvia'],
        '+961' => ['length' => [7, 8], 'pattern' => '/^\d{7,8}$/', 'name' => 'Lebanon'],
        '+266' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Lesotho'],
        '+231' => ['length' => [7, 8], 'pattern' => '/^\d{7,8}$/', 'name' => 'Liberia'],
        '+218' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Libya'],
        '+423' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Liechtenstein'],
        '+370' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Lithuania'],
        '+352' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Luxembourg'],
        '+853' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Macau'],
        '+389' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Macedonia'],
        '+261' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Madagascar'],
        '+265' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Malawi'],
        '+960' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Maldives'],
        '+223' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Mali'],
        '+356' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Malta'],
        '+692' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Marshall Islands'],
        '+596' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Martinique'],
        '+222' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Mauritania'],
        '+230' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Mauritius'],
        '+262' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Mayotte'],
        '+691' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Micronesia'],
        '+373' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Moldova'],
        '+377' => ['length' => [8, 9], 'pattern' => '/^\d{8,9}$/', 'name' => 'Monaco'],
        '+976' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Mongolia'],
        '+382' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Montenegro'],
        '+1664' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Montserrat'],
        '+212' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Morocco'],
        '+258' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Mozambique'],
        '+95' => ['length' => [8, 9], 'pattern' => '/^\d{8,9}$/', 'name' => 'Myanmar'],
        '+264' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Namibia'],
        '+674' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Nauru'],
        '+977' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Nepal'],
        '+31' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Netherlands'],
        '+687' => ['length' => 6, 'pattern' => '/^\d{6}$/', 'name' => 'New Caledonia'],
        '+64' => ['length' => [8, 9], 'pattern' => '/^\d{8,9}$/', 'name' => 'New Zealand'],
        '+505' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Nicaragua'],
        '+227' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Niger'],
        '+683' => ['length' => 4, 'pattern' => '/^\d{4}$/', 'name' => 'Niue'],
        '+850' => ['length' => [8, 10], 'pattern' => '/^\d{8,10}$/', 'name' => 'North Korea'],
        '+1670' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Northern Mariana Islands'],
        '+47' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Norway'],
        '+968' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Oman'],
        '+680' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Palau'],
        '+970' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Palestine'],
        '+507' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Panama'],
        '+675' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Papua New Guinea'],
        '+595' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Paraguay'],
        '+51' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Peru'],
        '+48' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Poland'],
        '+351' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Portugal'],
        '+1787' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Puerto Rico'],
        '+974' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Qatar'],
        '+242' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Republic of the Congo'],
        '+40' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Romania'],
        '+250' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Rwanda'],
        '+290' => ['length' => 4, 'pattern' => '/^\d{4}$/', 'name' => 'Saint Helena'],
        '+1869' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Saint Kitts and Nevis'],
        '+1758' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Saint Lucia'],
        '+508' => ['length' => 6, 'pattern' => '/^\d{6}$/', 'name' => 'Saint Pierre and Miquelon'],
        '+1784' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Saint Vincent and the Grenadines'],
        '+685' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Samoa'],
        '+378' => ['length' => [8, 10], 'pattern' => '/^\d{8,10}$/', 'name' => 'San Marino'],
        '+239' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Sao Tome and Principe'],
        '+221' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Senegal'],
        '+381' => ['length' => [8, 9], 'pattern' => '/^\d{8,9}$/', 'name' => 'Serbia'],
        '+248' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Seychelles'],
        '+232' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Sierra Leone'],
        '+421' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Slovakia'],
        '+386' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Slovenia'],
        '+677' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Solomon Islands'],
        '+252' => ['length' => [8, 9], 'pattern' => '/^\d{8,9}$/', 'name' => 'Somalia'],
        '+211' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'South Sudan'],
        '+249' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Sudan'],
        '+597' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Suriname'],
        '+268' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Swaziland'],
        '+46' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Sweden'],
        '+41' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Switzerland'],
        '+963' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Syria'],
        '+886' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Taiwan'],
        '+992' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Tajikistan'],
        '+255' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Tanzania'],
        '+228' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Togo'],
        '+690' => ['length' => 4, 'pattern' => '/^\d{4}$/', 'name' => 'Tokelau'],
        '+676' => ['length' => 5, 'pattern' => '/^\d{5}$/', 'name' => 'Tonga'],
        '+1868' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Trinidad and Tobago'],
        '+216' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Tunisia'],
        '+993' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Turkmenistan'],
        '+1649' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Turks and Caicos Islands'],
        '+688' => ['length' => 6, 'pattern' => '/^\d{6}$/', 'name' => 'Tuvalu'],
        '+1340' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'U.S. Virgin Islands'],
        '+256' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Uganda'],
        '+380' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Ukraine'],
        '+598' => ['length' => 8, 'pattern' => '/^\d{8}$/', 'name' => 'Uruguay'],
        '+998' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Uzbekistan'],
        '+678' => ['length' => 7, 'pattern' => '/^\d{7}$/', 'name' => 'Vanuatu'],
        '+379' => ['length' => [8, 10], 'pattern' => '/^\d{8,10}$/', 'name' => 'Vatican'],
        '+58' => ['length' => 10, 'pattern' => '/^\d{10}$/', 'name' => 'Venezuela'],
        '+681' => ['length' => 6, 'pattern' => '/^\d{6}$/', 'name' => 'Wallis and Futuna'],
        '+967' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Yemen'],
        '+260' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Zambia'],
        '+263' => ['length' => 9, 'pattern' => '/^\d{9}$/', 'name' => 'Zimbabwe'],
    ];

    public static function validatePhone($countryCode, $phoneNumber)
    {
        if (!isset(self::$countryRules[$countryCode])) {
            // Fallback validation for unsupported country codes
            $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
            $phoneLength = strlen($phoneNumber);
            
            if ($phoneLength < 7 || $phoneLength > 15) {
                return [
                    'valid' => false, 
                    'message' => 'Phone number must be between 7-15 digits.'
                ];
            }
            
            return ['valid' => true, 'message' => 'Valid phone number.'];
        }

        $rule = self::$countryRules[$countryCode];
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        $phoneLength = strlen($phoneNumber);

        // Handle both single length and array of lengths
        $expectedLength = $rule['length'];
        $isValidLength = false;
        $lengthMessage = '';
        
        if (is_array($expectedLength)) {
            $isValidLength = in_array($phoneLength, $expectedLength);
            $lengthMessage = implode(' or ', $expectedLength) . ' digits';
        } else {
            $isValidLength = ($phoneLength === $expectedLength);
            $lengthMessage = $expectedLength . ' digits';
        }

        if (!$isValidLength) {
            return [
                'valid' => false, 
                'message' => "Phone number for {$rule['name']} must be exactly {$lengthMessage}."
            ];
        }

        if (!preg_match($rule['pattern'], $phoneNumber)) {
            return [
                'valid' => false, 
                'message' => "Invalid phone number format for {$rule['name']}."
            ];
        }

        return ['valid' => true, 'message' => 'Valid phone number.'];
    }

    public static function getCountryRule($countryCode)
    {
        return self::$countryRules[$countryCode] ?? null;
    }

    public static function getAllCountryRules()
    {
        return self::$countryRules;
    }
}