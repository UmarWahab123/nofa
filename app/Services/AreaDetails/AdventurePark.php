<?php

namespace App\Services\AreaDetails;

class AdventurePark
{
    public static function get_info()
    {
        return [
            "accent_color" => '#019762',
            "header_text_main_color" => "#000000",
            "header_main_logo" => "/images/logo-black-fit.png",
            "sub_feature_photo" => "/images/featured/adventure-park-sub-feature.png",
            "sub_feature_price" => "250",
            "sub_feature_price_terms" => "/person",
            "sub_feature_price_bg_color" => "#019762",
            "sub_feature_price_color" => "#FFFFFF",
            "sub_feature_title" => "Adventure Park at Nofa: Where Thrills Begin",
            "sub_feature_description" => "Nofa’s brand new Adventure Park is a thrill-seeker’s paradise with over 250 adrenaline-pumping games including a giant zip line, free fall tower, wall climbing, and obstacle trails. Whether you’re visiting with family, friends, or a team, this is the place to unleash your wild side.",
            "features_title" => "Top Activities",
            "features_description" => "From soaring zip lines to daring obstacle courses, adventure is calling—are you in?",
            "feature_list" => [
                [
                    'icon' => '<svg width="32" height="32" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M45 50C45 45.1667 44.0833 40.625 42.25 36.375C40.4167 32.125 37.9167 28.4167 34.75 25.25C31.5833 22.0833 27.875 19.5833 23.625 17.75C19.375 15.9167 14.8333 15 10 15V10C15.5 10 20.6775 11.0525 25.5325 13.1575C30.3875 15.2625 34.6267 18.1267 38.25 21.75C41.8733 25.3733 44.7383 29.6133 46.845 34.47C48.9517 39.3267 50.0033 44.5033 50 50H45Z" fill="white"/>
                                </svg>',
                    'label' => '600m Zip Line',
                    'bg-color' => '#019762',
                ],
                [
                    'icon' => '<svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M46.4297 14.6696C45.0734 11.4311 42.7902 8.66571 39.867 6.72081C36.9439 4.77591 33.5111 3.73828 30.0001 3.73828C26.489 3.73828 23.0562 4.77591 20.1331 6.72081C17.2099 8.66571 14.9267 11.4311 13.5704 14.6696C10.6412 16.0084 8.15832 18.1607 6.41733 20.8703C4.67634 23.5798 3.75052 26.7325 3.75005 29.9532C3.72662 38.9063 11.2501 46.6407 20.1891 46.8751C22.9386 46.9414 25.6628 46.3356 28.1251 45.1102V54.3751C28.1251 54.8724 28.3226 55.3493 28.6742 55.7009C29.0259 56.0525 29.5028 56.2501 30.0001 56.2501C30.4973 56.2501 30.9743 56.0525 31.3259 55.7009C31.6775 55.3493 31.8751 54.8724 31.8751 54.3751V45.1102C34.2061 46.2674 36.7726 46.8713 39.3751 46.8751H39.8016C48.7501 46.6407 56.2758 38.9063 56.2501 29.9532C56.2496 26.7325 55.3238 23.5798 53.5828 20.8703C51.8418 18.1607 49.3589 16.0084 46.4297 14.6696ZM39.7149 43.1251C36.9188 43.1979 34.1724 42.3769 31.8751 40.7813V31.172L42.0891 26.0673C42.3095 25.9571 42.506 25.8046 42.6674 25.6184C42.8289 25.4323 42.9521 25.2162 43.03 24.9824C43.1079 24.7487 43.139 24.5019 43.1215 24.2561C43.1041 24.0104 43.0384 23.7705 42.9282 23.5501C42.818 23.3297 42.6655 23.1332 42.4793 22.9718C42.2932 22.8103 42.0771 22.6871 41.8434 22.6092C41.6096 22.5313 41.3628 22.5002 41.1171 22.5177C40.8713 22.5351 40.6314 22.6008 40.411 22.711L31.8751 26.9673V20.6251C31.8751 20.1278 31.6775 19.6509 31.3259 19.2993C30.9743 18.9476 30.4973 18.7501 30.0001 18.7501C29.5028 18.7501 29.0259 18.9476 28.6742 19.2993C28.3226 19.6509 28.1251 20.1278 28.1251 20.6251V32.5923L19.5891 28.322C19.1441 28.0994 18.6288 28.0628 18.1567 28.2202C17.6847 28.3775 17.2945 28.7159 17.0719 29.161C16.8494 29.6061 16.8128 30.1213 16.9701 30.5934C17.1275 31.0655 17.4659 31.4557 17.911 31.6782L28.1251 36.7829V40.7673C25.8283 42.364 23.0815 43.1852 20.2852 43.111C13.336 42.9446 7.4813 36.9188 7.50005 29.9626C7.49828 27.3464 8.28158 24.79 9.74862 22.6239C11.2157 20.4578 13.299 18.7817 15.729 17.8126C15.9727 17.7147 16.1932 17.5667 16.3761 17.3781C16.559 17.1896 16.7003 16.9647 16.7907 16.718C17.7797 14.0096 19.5774 11.6706 21.9402 10.018C24.303 8.36541 27.1167 7.47906 30.0001 7.47906C32.8834 7.47906 35.6971 8.36541 38.0599 10.018C40.4227 11.6706 42.2204 14.0096 43.2094 16.718C43.2999 16.9647 43.4411 17.1896 43.624 17.3781C43.8069 17.5667 44.0274 17.7147 44.2711 17.8126C46.7008 18.7823 48.7837 20.4584 50.2507 22.6244C51.7176 24.7904 52.5012 27.3466 52.5001 29.9626C52.5188 36.9188 46.6641 42.9446 39.7149 43.1251Z" fill="white"/>
                                </svg>',
                    'label' => 'Giant Free Fall',
                    'bg-color' => '#019762',
                ],
                [
                    'icon' => '<svg width="32" height="32" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M40 10L30.9475 19.0525C30.2509 19.7493 29.4239 20.302 28.5136 20.6791C27.6034 21.0561 26.6278 21.2501 25.6425 21.25H16.25L10.9475 26.5525C10.2507 27.2491 9.698 28.0761 9.32095 28.9864C8.94389 29.8966 8.74988 30.8722 8.75 31.8575V40M16.25 27.5V38.89C16.2508 39.8513 16.5365 40.7907 17.071 41.5897C17.6055 42.3886 18.3649 43.0112 19.2531 43.3788C20.1413 43.7464 21.1185 43.8425 22.0613 43.6549C23.0041 43.4674 23.8701 43.0046 24.55 42.325L33.125 33.75H33.75L34.49 35.23C36.4289 39.1084 39.7239 42.1401 43.75 43.75M30 44.995L29.86 44.72L29.375 43.75L30 44.995ZM30 44.995C32.927 50.6838 37.8097 55.1245 43.75 57.5M48.75 60V20L42.5 13.75M30 1.25L36.25 7.5M26.25 21.25V33.75M19.2375 16.25C19.2375 16.25 14.7125 14.8575 13.9 11.81C13.599 10.6813 13.7565 9.47942 14.3382 8.46642C14.9199 7.45342 15.8785 6.71152 17.005 6.4025C17.5625 6.25333 18.144 6.21592 18.716 6.29245C19.288 6.36897 19.8392 6.55791 20.3379 6.84838C20.8366 7.13885 21.2729 7.52511 21.6216 7.98491C21.9704 8.44472 22.2247 8.96898 22.37 9.5275C23.18 12.575 19.965 16.0525 19.965 16.0525L19.2375 16.25Z"
                                 stroke="white" stroke-width="4.5"/>
                                </svg>',
                    'label' => 'Wall Climbing Zone',
                    'bg-color' => '#019762',
                ],
                [
                    'icon' => '<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 10L20 20.254V29.968L10.857 44M40 10L28 20.254V29.968L37.143 44" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M24 12C26.2091 12 28 10.2091 28 8C28 5.79086 26.2091 4 24 4C21.7909 4 20 5.79086 20 8C20 10.2091 21.7909 12 24 12Z" stroke="white" stroke-width="4"/>
                                </svg>',
                    'label' => 'Obstacle Tracks',
                    'bg-color' => '#019762',
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="40" height="40"
                            color="white" fill="none">
                            <path
                                d="M15.5 11C15.5 9.067 13.933 7.5 12 7.5C10.067 7.5 8.5 9.067 8.5 11C8.5 12.933 10.067 14.5 12 14.5C13.933 14.5 15.5 12.933 15.5 11Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path
                                d="M15.4827 11.3499C15.8047 11.4475 16.1462 11.5 16.5 11.5C18.433 11.5 20 9.933 20 8C20 6.067 18.433 4.5 16.5 4.5C14.6851 4.5 13.1928 5.8814 13.0173 7.65013"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path
                                d="M10.9827 7.65013C10.8072 5.8814 9.31492 4.5 7.5 4.5C5.567 4.5 4 6.067 4 8C4 9.933 5.567 11.5 7.5 11.5C7.85381 11.5 8.19535 11.4475 8.51727 11.3499"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path d="M22 16.5C22 13.7386 19.5376 11.5 16.5 11.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M17.5 19.5C17.5 16.7386 15.0376 14.5 12 14.5C8.96243 14.5 6.5 16.7386 6.5 19.5"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path d="M7.5 11.5C4.46243 11.5 2 13.7386 2 16.5" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>',
                    'label' => "Team & Kids' Games",
                    'bg-color' => '#019762',
                ]
            ],
            'features_img' => "/images/featured/adventure-park-features.png",
            'features_bg' => "/images/featured/adventure-park-features-bg.png",
            'call_to_action_img' => "/images/featured/adventure-park-cta-img-bg.jpg",
            'call_to_action_bg' => "/images/featured/adventure-park-cta-bg.png",
            'call_to_action_fg_color' => "#FFFFFF",
            'call_to_action_title' => "Unleash the Thrill at Adventure Park!",
            'call_to_action_description' => "Get your adrenaline pumping with over 250 thrilling games—from zip lines to obstacle trails—perfect for families, friends, and teams.",
            'call_to_action_img_1' => "https://www.nofaresorts.com/ver/tr/images/africanresortslider/Slider6.jpg",
            'call_to_action_img_2' => "https://halayallaimages-new.s3.me-south-1.amazonaws.com/images/venues/provider_venue_62e9446d1753e.jpg",
            'call_to_action_img_3' => "https://halayallaimages-new.s3.me-south-1.amazonaws.com/images/venues/provider_venue_62e940fb9f292.jpg",
            'open_time_title' => 'Open Thursday - Saturday',
            'open_time_value' => '10:00 AM – 6:00 PM',
            'show_all_ages' => false,
            'ticket_title' => "From SAR 250",
            'ticket_value' => "Per Person",
        ];
    }
}
