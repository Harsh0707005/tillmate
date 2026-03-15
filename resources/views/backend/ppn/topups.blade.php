<div class="ppn-topups-content">
    @include('backend.ppn.partials.alerts')

    <div class="card">
        <div class="card-body" style="padding: 0;">
            <div class="ppn-search-box" style="display: flex; width: 100%; flex-direction: column; align-items: flex-start; gap: 6px; padding: 0 16px; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; width: 100%; gap: 8px; padding: 12px 12px; border: 1px solid #E5E7EB; border-radius: 8px; background: #fff;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="width: 20.008px; height: 20.008px; flex-shrink: 0;">
                        <circle cx="9.21967" cy="9.21942" r="5.88495" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.6735 16.6734L13.3805 13.3804" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <input type="text" id="topup-search" class="ppn-search-input" placeholder="Search by name, operator, country or ID" style="flex: 1 0 0; border: none; outline: none; color: var(--Greyscale-400, #6A7282); font-family: Geist, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 16px; font-style: normal; font-weight: 400; line-height: normal; letter-spacing: -0.16px; background: transparent;">
                </div>
            </div>
            <div id="topups-list" class="ppn-expandable-list"></div>
            <div id="topups-empty" class="ppn-empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px; aspect-ratio: 1/1;">
                    <path d="M3 6C3 5.80109 3.07902 5.61032 3.21967 5.46967C3.36032 5.32902 3.55109 5.25 3.75 5.25H20.25C20.4489 5.25 20.6397 5.32902 20.7803 5.46967C20.921 5.61032 21 5.80109 21 6C21 6.19891 20.921 6.38968 20.7803 6.53033C20.6397 6.67098 20.4489 6.75 20.25 6.75H3.75C3.55109 6.75 3.36032 6.67098 3.21967 6.53033C3.07902 6.38968 3 6.19891 3 6ZM3.75 12.75H10.5C10.6989 12.75 10.8897 12.671 11.0303 12.5303C11.171 12.3897 11.25 12.1989 11.25 12C11.25 11.8011 11.171 11.6103 11.0303 11.4697C10.8897 11.329 10.6989 11.25 10.5 11.25H3.75C3.55109 11.25 3.36032 11.329 3.21967 11.4697C3.07902 11.6103 3 11.8011 3 12C3 12.1989 3.07902 12.3897 3.21967 12.5303C3.36032 12.671 3.55109 12.75 3.75 12.75ZM12 17.25H3.75C3.55109 17.25 3.36032 17.329 3.21967 17.4697C3.07902 17.6103 3 17.8011 3 18C3 18.1989 3.07902 18.3897 3.21967 18.5303C3.36032 18.671 3.55109 18.75 3.75 18.75H12C12.1989 18.75 12.3897 18.671 12.5303 18.5303C12.671 18.3897 12.75 18.1989 12.75 18C12.75 17.8011 12.671 17.6103 12.5303 17.4697C12.3897 17.329 12.1989 17.25 12 17.25ZM22.2806 17.4694L20.3775 15.5625C20.8891 14.787 21.0947 13.8493 20.9543 12.9309C20.814 12.0125 20.3377 11.1789 19.6179 10.5916C18.898 10.0044 17.9857 9.70522 17.0579 9.75216C16.13 9.7991 15.2526 10.1888 14.5957 10.8457C13.9388 11.5026 13.5491 12.38 13.5022 13.3079C13.4552 14.2357 13.7544 15.148 14.3416 15.8679C14.9289 16.5877 15.7625 17.064 16.6809 17.2043C17.5993 17.3447 18.537 17.1391 19.3125 16.6275L21.2156 18.5306C21.3564 18.6714 21.5472 18.7504 21.7463 18.7504C21.9453 18.7504 22.1361 18.6714 22.2769 18.5306C22.4176 18.3899 22.4967 18.199 22.4967 18C22.4967 17.801 22.4176 17.6101 22.2769 17.4694H22.2806Z" fill="#049228"/>
                </svg>
                <div class="ppn-empty-title">Start typing to see results</div>
                <div class="ppn-empty-subtitle">Results will appear here</div>
            </div>
        </div>
    </div>

    @include('backend.ppn.partials.result-modal')

    <script>
    (function(){
        var TOPUP_PRODUCTS = @json($products ?? []);

        // Country code to name mapping
        var countryNames = {
            'AD': 'Andorra', 'AE': 'United Arab Emirates', 'AF': 'Afghanistan', 'AG': 'Antigua and Barbuda',
            'AI': 'Anguilla', 'AL': 'Albania', 'AM': 'Armenia', 'AO': 'Angola', 'AQ': 'Antarctica',
            'AR': 'Argentina', 'AS': 'American Samoa', 'AT': 'Austria', 'AU': 'Australia', 'AW': 'Aruba',
            'AX': 'Åland Islands', 'AZ': 'Azerbaijan', 'BA': 'Bosnia and Herzegovina', 'BB': 'Barbados',
            'BD': 'Bangladesh', 'BE': 'Belgium', 'BF': 'Burkina Faso', 'BG': 'Bulgaria', 'BH': 'Bahrain',
            'BI': 'Burundi', 'BJ': 'Benin', 'BL': 'Saint Barthélemy', 'BM': 'Bermuda', 'BN': 'Brunei',
            'BO': 'Bolivia', 'BQ': 'Caribbean Netherlands', 'BR': 'Brazil', 'BS': 'Bahamas', 'BT': 'Bhutan',
            'BV': 'Bouvet Island', 'BW': 'Botswana', 'BY': 'Belarus', 'BZ': 'Belize', 'CA': 'Canada',
            'CC': 'Cocos Islands', 'CD': 'Congo (DRC)', 'CF': 'Central African Republic', 'CG': 'Congo',
            'CH': 'Switzerland', 'CI': 'Côte d\'Ivoire', 'CK': 'Cook Islands', 'CL': 'Chile', 'CM': 'Cameroon',
            'CN': 'China', 'CO': 'Colombia', 'CR': 'Costa Rica', 'CU': 'Cuba', 'CV': 'Cape Verde',
            'CW': 'Curaçao', 'CX': 'Christmas Island', 'CY': 'Cyprus', 'CZ': 'Czech Republic', 'DE': 'Germany',
            'DJ': 'Djibouti', 'DK': 'Denmark', 'DM': 'Dominica', 'DO': 'Dominican Republic', 'DZ': 'Algeria',
            'EC': 'Ecuador', 'EE': 'Estonia', 'EG': 'Egypt', 'EH': 'Western Sahara', 'ER': 'Eritrea',
            'ES': 'Spain', 'ET': 'Ethiopia', 'FI': 'Finland', 'FJ': 'Fiji', 'FK': 'Falkland Islands',
            'FM': 'Micronesia', 'FO': 'Faroe Islands', 'FR': 'France', 'GA': 'Gabon', 'GB': 'United Kingdom',
            'GD': 'Grenada', 'GE': 'Georgia', 'GF': 'French Guiana', 'GG': 'Guernsey', 'GH': 'Ghana',
            'GI': 'Gibraltar', 'GL': 'Greenland', 'GM': 'Gambia', 'GN': 'Guinea', 'GP': 'Guadeloupe',
            'GQ': 'Equatorial Guinea', 'GR': 'Greece', 'GS': 'South Georgia', 'GT': 'Guatemala', 'GU': 'Guam',
            'GW': 'Guinea-Bissau', 'GY': 'Guyana', 'HK': 'Hong Kong', 'HM': 'Heard Island', 'HN': 'Honduras',
            'HR': 'Croatia', 'HT': 'Haiti', 'HU': 'Hungary', 'ID': 'Indonesia', 'IE': 'Ireland',
            'IL': 'Israel', 'IM': 'Isle of Man', 'IN': 'India', 'IO': 'British Indian Ocean Territory',
            'IQ': 'Iraq', 'IR': 'Iran', 'IS': 'Iceland', 'IT': 'Italy', 'JE': 'Jersey', 'JM': 'Jamaica',
            'JO': 'Jordan', 'JP': 'Japan', 'KE': 'Kenya', 'KG': 'Kyrgyzstan', 'KH': 'Cambodia',
            'KI': 'Kiribati', 'KM': 'Comoros', 'KN': 'Saint Kitts and Nevis', 'KP': 'North Korea',
            'KR': 'South Korea', 'KW': 'Kuwait', 'KY': 'Cayman Islands', 'KZ': 'Kazakhstan', 'LA': 'Laos',
            'LB': 'Lebanon', 'LC': 'Saint Lucia', 'LI': 'Liechtenstein', 'LK': 'Sri Lanka', 'LR': 'Liberia',
            'LS': 'Lesotho', 'LT': 'Lithuania', 'LU': 'Luxembourg', 'LV': 'Latvia', 'LY': 'Libya',
            'MA': 'Morocco', 'MC': 'Monaco', 'MD': 'Moldova', 'ME': 'Montenegro', 'MF': 'Saint Martin',
            'MG': 'Madagascar', 'MH': 'Marshall Islands', 'MK': 'North Macedonia', 'ML': 'Mali',
            'MM': 'Myanmar', 'MN': 'Mongolia', 'MO': 'Macao', 'MP': 'Northern Mariana Islands', 'MQ': 'Martinique',
            'MR': 'Mauritania', 'MS': 'Montserrat', 'MT': 'Malta', 'MU': 'Mauritius', 'MV': 'Maldives',
            'MW': 'Malawi', 'MX': 'Mexico', 'MY': 'Malaysia', 'MZ': 'Mozambique', 'NA': 'Namibia',
            'NC': 'New Caledonia', 'NE': 'Niger', 'NF': 'Norfolk Island', 'NG': 'Nigeria', 'NI': 'Nicaragua',
            'NL': 'Netherlands', 'NO': 'Norway', 'NP': 'Nepal', 'NR': 'Nauru', 'NU': 'Niue',
            'NZ': 'New Zealand', 'OM': 'Oman', 'PA': 'Panama', 'PE': 'Peru', 'PF': 'French Polynesia',
            'PG': 'Papua New Guinea', 'PH': 'Philippines', 'PK': 'Pakistan', 'PL': 'Poland',
            'PM': 'Saint Pierre and Miquelon', 'PN': 'Pitcairn', 'PR': 'Puerto Rico', 'PS': 'Palestine',
            'PT': 'Portugal', 'PW': 'Palau', 'PY': 'Paraguay', 'QA': 'Qatar', 'RE': 'Réunion',
            'RO': 'Romania', 'RS': 'Serbia', 'RU': 'Russia', 'RW': 'Rwanda', 'SA': 'Saudi Arabia',
            'SB': 'Solomon Islands', 'SC': 'Seychelles', 'SD': 'Sudan', 'SE': 'Sweden', 'SG': 'Singapore',
            'SH': 'Saint Helena', 'SI': 'Slovenia', 'SJ': 'Svalbard and Jan Mayen', 'SK': 'Slovakia',
            'SL': 'Sierra Leone', 'SM': 'San Marino', 'SN': 'Senegal', 'SO': 'Somalia', 'SR': 'Suriname',
            'SS': 'South Sudan', 'ST': 'São Tomé and Príncipe', 'SV': 'El Salvador', 'SX': 'Sint Maarten',
            'SY': 'Syria', 'SZ': 'Eswatini', 'TC': 'Turks and Caicos Islands', 'TD': 'Chad',
            'TF': 'French Southern Territories', 'TG': 'Togo', 'TH': 'Thailand', 'TJ': 'Tajikistan',
            'TK': 'Tokelau', 'TL': 'Timor-Leste', 'TM': 'Turkmenistan', 'TN': 'Tunisia', 'TO': 'Tonga',
            'TR': 'Turkey', 'TT': 'Trinidad and Tobago', 'TV': 'Tuvalu', 'TW': 'Taiwan', 'TZ': 'Tanzania',
            'UA': 'Ukraine', 'UG': 'Uganda', 'UM': 'U.S. Outlying Islands', 'US': 'United States',
            'UY': 'Uruguay', 'UZ': 'Uzbekistan', 'VA': 'Vatican City', 'VC': 'Saint Vincent and the Grenadines',
            'VE': 'Venezuela', 'VG': 'British Virgin Islands', 'VI': 'U.S. Virgin Islands', 'VN': 'Vietnam',
            'VU': 'Vanuatu', 'WF': 'Wallis and Futuna', 'WS': 'Samoa', 'YE': 'Yemen', 'YT': 'Mayotte',
            'ZA': 'South Africa', 'ZM': 'Zambia', 'ZW': 'Zimbabwe'
        };

        function getCountryName(code) {
            if (!code) return '';
            var upperCode = String(code).toUpperCase().trim();
            return countryNames[upperCode] || code;
        }

        function toStr(v){ return (v===undefined||v===null)?'':String(v); }

        function renderTopups(items){
            var $list = $('#topups-list');
            var $empty = $('#topups-empty');
            if(!items || !items.length){
                $list.html('');
                $empty.show();
                return;
            }
            $empty.hide();
            var rows = items.map(function(p, index){
                var id = toStr(p.productId);
                var name = toStr(p.productName);
                var country = toStr(p.countryCode);
                var operator = toStr(p.operatorName);
                var uniqueId = 'topup-' + id + '-' + index;

                var safeName = $('<div>').text(name).html();
                var countryName = getCountryName(country);
                var safeCountry = $('<div>').text(countryName).html();
                
                var mobileHintId = 'topup-mobile-hint-' + uniqueId;
                var amountHintId = 'topup-amount-hint-' + uniqueId;
                var amountInputId = 'topup-amount-input-' + uniqueId;

                var formHtml = ''+
                    '<form method="POST" action="{{ route('ppn.topup.submit') }}" class="ppn-expandable-form">'+
                        '@csrf'.replace('@csrf','<?php echo csrf_field(); ?>')+
                        '<input type="hidden" name="productId" value="'+id+'">'+
                        '<div class="ppn-form-group">'+
                            '<label class="ppn-form-label">Mobile Number</label>'+
                            '<div class="ppn-input-wrapper">'+
                                '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="ppn-input-icon" style="width: 20px; height: 20px; flex-shrink: 0;">'+
                                    '<path fill-rule="evenodd" clip-rule="evenodd" d="M9.04671 10.9533C8.07171 9.97831 7.33671 8.88664 6.84837 7.77914C6.74504 7.54497 6.80587 7.27081 6.98671 7.08997L7.66921 6.40831C8.22837 5.84914 8.22837 5.05831 7.74004 4.56997L6.76171 3.59164C6.11087 2.94081 5.05587 2.94081 4.40504 3.59164L3.86171 4.13497C3.24421 4.75247 2.98671 5.64331 3.15337 6.52664C3.56504 8.70414 4.83004 11.0883 6.87087 13.1291C8.91171 15.17 11.2959 16.435 13.4734 16.8466C14.3567 17.0133 15.2475 16.7558 15.865 16.1383L16.4075 15.5958C17.0584 14.945 17.0584 13.89 16.4075 13.2391L15.43 12.2616C14.9417 11.7733 14.15 11.7733 13.6625 12.2616L12.91 13.015C12.7292 13.1958 12.455 13.2566 12.2209 13.1533C11.1134 12.6641 10.0217 11.9283 9.04671 10.9533Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                '</svg>'+
                                '<input type="text" name="mobile" class="ppn-input" placeholder="Enter mobile number" required>'+
                            '</div>'+
                            '<div class="ppn-input-hint">'+
                                '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none" class="ppn-hint-icon">'+
                                    '<circle cx="5" cy="5" r="4" stroke="#4A5565" stroke-width="0.5"/>'+
                                    '<path d="M5 3V5" stroke="#4A5565" stroke-width="0.5" stroke-linecap="round"/>'+
                                    '<path d="M5 7H5.01" stroke="#4A5565" stroke-width="0.5" stroke-linecap="round"/>'+
                                '</svg>'+
                                '<span id="'+mobileHintId+'">Enter in international format without + prefix (digits only).</span>'+
                            '</div>'+
                        '</div>'+
                        '<div class="ppn-form-group">'+
                            '<label class="ppn-form-label">Recipient Email</label>'+
                            '<div class="ppn-input-wrapper">'+
                                '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="ppn-input-icon" style="width: 20px; height: 20px; flex-shrink: 0;">'+
                                    '<rect x="2.5" y="3.75" width="15" height="12.5" rx="4" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                    '<path d="M5.83337 7.48633L9.33723 9.01403C9.76039 9.19853 10.2411 9.19926 10.6648 9.01604L14.1667 7.50184" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                '</svg>'+
                                '<input type="email" name="recipient" class="ppn-input" placeholder="jbill@gmail.com" required>'+
                            '</div>'+
                        '</div>'+
                        '<div class="ppn-form-group">'+
                            '<label class="ppn-form-label">Amount</label>'+
                            
                            // Amount Input (shown when min !== max)
                            '<div class="ppn-amount-input-wrapper" id="ppn-amount-input-wrapper-'+uniqueId+'">'+
                                '<div class="ppn-input-wrapper">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="ppn-input-icon" style="width: 20px; height: 20px; flex-shrink: 0;">'+
                                        '<path d="M4.01331 14.49C5.38497 16.3117 7.55747 17.5 9.99997 17.5C14.125 17.5 17.5 14.125 17.5 10C17.5 5.875 14.125 2.5 9.99997 2.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                        '<path d="M4.01333 14.49C3.06833 13.235 2.5 11.6825 2.5 10C2.5 5.875 5.875 2.5 10 2.5" stroke="black" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>'+
                                        '<path d="M9.79167 5.8335V6.87516" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                        '<path d="M9.79167 14.1667V13.125" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                        '<path d="M11.8642 8.33333C11.81 7.52 11.1392 6.875 10.3125 6.875H9.17087C8.36254 6.875 7.70837 7.53 7.70837 8.3375C7.70837 9.00833 8.16504 9.59333 8.81504 9.75667L10.7675 10.2467C11.4184 10.41 11.8742 10.995 11.8742 11.6658C11.8742 12.4742 11.2192 13.1283 10.4117 13.1283H9.27004C8.44171 13.1283 7.77087 12.4817 7.71754 11.6667" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                                    '</svg>'+
                                    '<input type="number" step="0.01" min="0.01" name="amount" id="'+amountInputId+'" class="ppn-input" placeholder="25.00" required>'+
                                '</div>'+
                                '<div class="ppn-input-hint">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none" class="ppn-hint-icon">'+
                                        '<circle cx="5" cy="5" r="4" stroke="#4A5565" stroke-width="0.5"/>'+
                                        '<path d="M5 3V5" stroke="#4A5565" stroke-width="0.5" stroke-linecap="round"/>'+
                                        '<path d="M5 7H5.01" stroke="#4A5565" stroke-width="0.5" stroke-linecap="round"/>'+
                                    '</svg>'+
                                    '<span id="'+amountHintId+'">Enter amount</span>'+
                                '</div>'+
                            '</div>'+
                            
                            // Fixed Amount Display (shown when min === max)
                            '<div class="ppn-fixed-amount" id="ppn-fixed-amount-'+uniqueId+'" style="display: none;">'+
                                '<div class="ppn-fixed-amount-container" style="display: flex; align-items: center; gap: 12px; padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px;">'+
                                    '<i class="fa fa-lock" style="font-size: 20px; color: #6a7282; flex-shrink: 0;"></i>'+
                                    '<div style="display: flex; flex-direction: column; gap: 4px; flex: 1;">'+
                                        '<span style="font-size: 12px; color: #6a7282; font-weight: 500;">Fixed Amount</span>'+
                                        '<span id="ppn-fixed-amount-value-'+uniqueId+'" style="font-size: 20px; color: #030712; font-weight: 600;">$0.00</span>'+
                                    '</div>'+
                                '</div>'+
                                '<div class="ppn-input-hint" style="margin-top: 6px;">'+
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none" class="ppn-hint-icon">'+
                                        '<circle cx="5" cy="5" r="4" stroke="#4A5565" stroke-width="0.5"/>'+
                                        '<path d="M5 3V5" stroke="#4A5565" stroke-width="0.5" stroke-linecap="round"/>'+
                                        '<path d="M5 7H5.01" stroke="#4A5565" stroke-width="0.5" stroke-linecap="round"/>'+
                                    '</svg>'+
                                    '<span>This amount cannot be changed</span>'+
                                '</div>'+
                            '</div>'+
                            
                            // Delivered Amount Display
                            '<div class="ppn-delivered-amount" id="topup-delivered-amount-'+uniqueId+'" style="display: none; margin-top: 8px;">'+
                                '<p style="font-size: 16px; color: #6a7282; margin: 0; font-weight: 400;">'+
                                    'Delivered Amount: <span id="topup-delivered-text-'+uniqueId+'" style="font-weight: 500;"></span>'+
                                '</p>'+
                            '</div>'+
                            
                            // Sales Tax Display
                            '<div class="ppn-sales-tax" id="topup-sales-tax-'+uniqueId+'" style="display: none; margin-top: 8px;">'+
                                '<p style="font-size: 16px; color: #6a7282; margin: 0; font-weight: 400;">'+
                                    'Sales Tax: <span id="topup-sales-tax-text-'+uniqueId+'" style="font-weight: 500;"></span>'+
                                '</p>'+
                            '</div>'+
                        '</div>'+
                        '<button type="submit" class="ppn-submit-btn">Send Mobile Top Up</button>'+
                    '</form>';

                return ''+
                '<div class="ppn-expandable-item" data-id="'+uniqueId+'" data-product-id="'+id+'" data-product-type="topup">'+
                    '<div class="ppn-expandable-header" onclick="toggleExpandable(\''+uniqueId+'\')">'+
                        '<div class="ppn-expandable-title-group">'+
                            '<div class="ppn-expandable-title">'+safeName+'</div>'+
                            '<div class="ppn-expandable-subtitle">'+safeCountry+'</div>'+
                        '</div>'+
                        '<div class="ppn-expandable-arrow">'+
                            '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">'+
                                '<path d="M10 16L14 12L10 8" stroke="#030712" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>'+
                            '</svg>'+
                        '</div>'+
                    '</div>'+
                    '<div class="ppn-expandable-content">'+
                        // Loading Indicator
                        '<div class="ppn-topup-loading" id="ppn-topup-loading-'+uniqueId+'" style="display: none; padding: 40px 20px; text-align: center;">'+
                            '<div class="spinner-border text-primary" role="status" style="width: 48px; height: 48px; border-width: 4px;">'+
                                '<span class="sr-only">Loading...</span>'+
                            '</div>'+
                            '<p style="font-size: 14px; color: #6a7282; margin: 16px 0 0 0; font-weight: 500;">Loading topup details...</p>'+
                        '</div>'+
                        // Form (shown by default, hidden when loading)
                        '<div class="ppn-topup-form-wrapper" id="ppn-topup-form-'+uniqueId+'">'+
                            formHtml+
                        '</div>'+
                    '</div>'+
                '</div>';
            }).join('');
            $list.html(rows);
        }

        function doFilter(q){
            q = (q||'').toLowerCase();
            if(!q){ $('#topups-list').html(''); $('#topups-empty').show(); return; }
            var filtered = TOPUP_PRODUCTS.filter(function(p){
                var id = toStr(p.productId).toLowerCase();
                var name = toStr(p.productName).toLowerCase();
                var op = toStr(p.operatorName).toLowerCase();
                var country = toStr(p.countryCode).toLowerCase();
                return id.indexOf(q) !== -1 || name.indexOf(q) !== -1 || op.indexOf(q) !== -1 || country.indexOf(q) !== -1;
            });
            renderTopups(filtered);
        }

        var debounceTimer=null;
        $(document).on('input', '#topup-search', function(){
            var val = this.value;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function(){ doFilter(val); }, 200);
        });
        
        // Load SKU data when topup item is expanded
        var originalToggleExpandable = window.toggleExpandable;
        window.toggleExpandable = function(id) {
            var $item = $('.ppn-expandable-item[data-id="' + id + '"]');
            var isExpanding = !$item.hasClass('expanded');
            var productType = $item.data('product-type');
            var productId = $item.data('product-id');
            
            // Toggle the expanded state
            $item.toggleClass('expanded');
            
            // If expanding a topup item and SKU data hasn't been loaded yet
            if (isExpanding && productType === 'topup' && productId && !$item.data('sku-loaded')) {
                var mobileHintId = 'topup-mobile-hint-' + id;
                var amountHintId = 'topup-amount-hint-' + id;
                var amountInputId = 'topup-amount-input-' + id;
                var loadingEl = document.getElementById('ppn-topup-loading-' + id);
                var formWrapper = document.getElementById('ppn-topup-form-' + id);
                
                // Show loading indicator, hide form
                if (loadingEl) loadingEl.style.display = 'block';
                if (formWrapper) formWrapper.style.display = 'none';
                
                // Fetch SKU data
                var skuUrl = '{{ route("digital-items.topups-skus") }}' + '?productId=' + encodeURIComponent(productId);
                fetch(skuUrl)
                    .then(function(response) { return response.json(); })
                    .then(function(data) {
                        // Hide loading indicator, show form
                        if (loadingEl) loadingEl.style.display = 'none';
                        if (formWrapper) formWrapper.style.display = 'block';
                        
                        if (data.success && data.skus && data.skus.length > 0) {
                            var sku = data.skus[0];
                            var localLen = sku.localPhoneNumberLength;
                            var prefixes = sku.internationalCountryCode || [];
                            
                            // Update phone format hint
                            var formatEl = document.getElementById(mobileHintId);
                            if (formatEl && localLen && prefixes && prefixes.length) {
                                var example = prefixes[0] + 'X'.repeat(localLen);
                                var prefixText = prefixes.join(', ');
                                formatEl.textContent = 'Format: ' + prefixText + ' + ' + localLen + ' digits. Example: ' + example;
                            } else if (formatEl) {
                                formatEl.textContent = 'Enter in international format without + prefix (digits only).';
                            }
                            
                            // Update amount min/max
                            var minFace = (sku.min && (sku.min.faceValueInWalletCurrency || sku.min.faceValue)) || 0;
                            var maxFace = (sku.max && (sku.max.faceValueInWalletCurrency || sku.max.faceValue)) || 0;
                            
                            var amountInput = document.getElementById(amountInputId);
                            var amountHintEl = document.getElementById(amountHintId);
                            var amountInputWrapper = document.getElementById('ppn-amount-input-wrapper-' + id);
                            var fixedAmountDisplay = document.getElementById('ppn-fixed-amount-' + id);
                            var fixedAmountValue = document.getElementById('ppn-fixed-amount-value-' + id);
                            
                            // Check if fixed amount (min === max)
                            var isFixedAmount = minFace > 0 && maxFace > 0 && minFace === maxFace;
                            
                            if (isFixedAmount) {
                                // Show fixed amount display, hide input
                                if (amountInputWrapper) amountInputWrapper.style.display = 'none';
                                if (fixedAmountDisplay) {
                                    fixedAmountDisplay.style.display = 'block';
                                    if (fixedAmountValue) {
                                        fixedAmountValue.textContent = '$' + minFace.toFixed(2);
                                    }
                                }
                                // Set the amount value for form submission
                                if (amountInput) {
                                    amountInput.value = minFace.toFixed(2);
                                }
                            } else {
                                // Show input, hide fixed amount display
                                if (amountInputWrapper) amountInputWrapper.style.display = 'block';
                                if (fixedAmountDisplay) fixedAmountDisplay.style.display = 'none';
                                
                                if (amountInput) {
                                    if (minFace > 0) {
                                        amountInput.setAttribute('min', minFace.toFixed(2));
                                    }
                                    if (maxFace > 0) {
                                        amountInput.setAttribute('max', maxFace.toFixed(2));
                                    }
                                }
                                
                                if (amountHintEl) {
                                    if (minFace && maxFace && maxFace > 0 && minFace !== maxFace) {
                                        amountHintEl.textContent = 'Min: ' + minFace.toFixed(2) + ', Max: ' + maxFace.toFixed(2);
                                    } else if (minFace) {
                                        amountHintEl.textContent = 'Min: ' + minFace.toFixed(2);
                                    } else {
                                        amountHintEl.textContent = 'Enter amount';
                                    }
                                }
                            }
                            
                            // Update Delivered Amount display
                            var deliveredAmountEl = document.getElementById('topup-delivered-amount-' + id);
                            var deliveredTextEl = document.getElementById('topup-delivered-text-' + id);
                            var minDelivered = sku.min && sku.min.deliveredAmount;
                            var maxDelivered = sku.max && sku.max.deliveredAmount;
                            var deliveredCurrency = (sku.min && sku.min.deliveryCurrencyCode) || (sku.max && sku.max.deliveryCurrencyCode) || (sku.min && sku.min.faceValueCurrency) || '';
                            
                            if (minDelivered !== undefined && minDelivered !== null && deliveredCurrency) {
                                var deliveredText = '';
                                if (minDelivered === maxDelivered || !maxDelivered) {
                                    deliveredText = minDelivered.toFixed(2) + ' ' + deliveredCurrency;
                                } else if (maxDelivered) {
                                    deliveredText = minDelivered.toFixed(2) + ' - ' + maxDelivered.toFixed(2) + ' ' + deliveredCurrency;
                                } else {
                                    deliveredText = minDelivered.toFixed(2) + ' ' + deliveredCurrency;
                                }
                                
                                if (deliveredTextEl) {
                                    deliveredTextEl.textContent = deliveredText;
                                }
                                if (deliveredAmountEl) {
                                    deliveredAmountEl.style.display = 'block';
                                }
                            } else {
                                if (deliveredAmountEl) {
                                    deliveredAmountEl.style.display = 'none';
                                }
                            }
                            
                            // Update Sales Tax display
                            var salesTaxEl = document.getElementById('topup-sales-tax-' + id);
                            var salesTaxTextEl = document.getElementById('topup-sales-tax-text-' + id);
                            var salesTax = sku.salesTax || 0;
                            
                            // Always show sales tax, even if it's 0
                            if (salesTaxTextEl) {
                                salesTaxTextEl.textContent = '$' + salesTax.toFixed(2);
                            }
                            if (salesTaxEl) {
                                salesTaxEl.style.display = 'block';
                            }
                            
                            // Mark as loaded
                            $item.data('sku-loaded', true);
                        }
                    })
                    .catch(function(error) {
                        console.error('Topup SKU load error:', error);
                        
                        // Hide loading indicator, show form (even if error, show empty form)
                        if (loadingEl) loadingEl.style.display = 'none';
                        if (formWrapper) formWrapper.style.display = 'block';
                    });
            }
        };
    })();
    </script>
</div>


