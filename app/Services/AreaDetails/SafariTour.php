<?php

namespace App\Services\AreaDetails;

class SafariTour
{
    public static function get_info()
    {
        return [
            "accent_color" => '#FFBA03',
            "header_text_main_color" => "#000000",
            "header_main_logo" => "/images/logo-black-fit.png",
            "sub_feature_photo" => "/images/featured/safari-tours-sub-feature.png",
            "sub_feature_price" => "150",
            "sub_feature_price_terms" => "/person",
            "sub_feature_price_bg_color" => "#8C7230",
            "sub_feature_price_color" => "#FFFFFF",
            "sub_feature_title" => "Experience the Wild Like Never Before",
            "sub_feature_description" => "Embark on a thrilling open-top safari & caged Unimog vehicle and discover over 85 exotic species across
                288 hectares of protected wilderness.  From majestic giraffes to rare al reem and powerful lions, Nofa
                Safari offers a real African-style adventure right here in Saudi Arabia.
                <br>
                <br>
                Our guided tours are led by wildlife experts, with safe, family-friendly vehicles and optional private
                or VIP tours.",
            "features_title" => "Experience Highlights",
            "features_description" => "Discover what makes our safari tours extraordinary with expert guides, diverse wildlife, and unforgettable experiences.",
            "feature_list" => [
                [
                    'icon' => '<svg width="32" height="32" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25 47.5C37.4264 47.5 47.5 37.4264 47.5 25C47.5 12.5736 37.4264 2.5 25 2.5C12.5736 2.5 2.5 12.5736 2.5 25C2.5 37.4264 12.5736 47.5 25 47.5Z"
                                        stroke="black" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M22.5 15V27.5H35" stroke="black" stroke-width="4" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    </svg>',
                    'label' => '60–90 minute guided tour',
                ],
                [
                    'icon' => '<svg width="32" height="32" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M56.25 20.625H54.0164L51.8391 10.4648C51.6562 9.6271 51.193 8.87677 50.5262 8.33774C49.8593 7.79871 49.0286 7.5032 48.1711 7.5H11.8289C10.9714 7.5032 10.1407 7.79871 9.47382 8.33774C8.80695 8.87677 8.34384 9.6271 8.16094 10.4648L5.98359 20.625H3.75C3.25272 20.625 2.77581 20.8225 2.42417 21.1742C2.07254 21.5258 1.875 22.0027 1.875 22.5C1.875 22.9973 2.07254 23.4742 2.42417 23.8258C2.77581 24.1775 3.25272 24.375 3.75 24.375H5.625V46.875C5.625 47.8696 6.02009 48.8234 6.72335 49.5266C7.42661 50.2299 8.38044 50.625 9.375 50.625H15C15.9946 50.625 16.9484 50.2299 17.6516 49.5266C18.3549 48.8234 18.75 47.8696 18.75 46.875V41.25H41.25V46.875C41.25 47.8696 41.6451 48.8234 42.3484 49.5266C43.0516 50.2299 44.0054 50.625 45 50.625H50.625C51.6196 50.625 52.5734 50.2299 53.2766 49.5266C53.9799 48.8234 54.375 47.8696 54.375 46.875V24.375H56.25C56.7473 24.375 57.2242 24.1775 57.5758 23.8258C57.9275 23.4742 58.125 22.9973 58.125 22.5C58.125 22.0027 57.9275 21.5258 57.5758 21.1742C57.2242 20.8225 56.7473 20.625 56.25 20.625ZM11.8289 11.25H48.1711L50.1797 20.625H9.82031L11.8289 11.25ZM15 46.875H9.375V41.25H15V46.875ZM45 46.875V41.25H50.625V46.875H45ZM50.625 37.5H35.625V30C35.625 29.5027 35.4275 29.0258 35.0758 28.6742C34.7242 28.3225 34.2473 28.125 33.75 28.125C33.2527 28.125 32.7758 28.3225 32.4242 28.6742C32.0725 29.0258 31.875 29.5027 31.875 30V37.5H28.125V30C28.125 29.5027 27.9275 29.0258 27.5758 28.6742C27.2242 28.3225 26.7473 28.125 26.25 28.125C25.7527 28.125 25.2758 28.3225 24.9242 28.6742C24.5725 29.0258 24.375 29.5027 24.375 30V37.5H9.375V24.375H50.625V37.5ZM13.125 30.9375C13.125 30.3812 13.29 29.8375 13.599 29.375C13.908 28.9124 14.3473 28.552 14.8612 28.3391C15.3751 28.1262 15.9406 28.0705 16.4862 28.179C17.0318 28.2876 17.5329 28.5554 17.9262 28.9488C18.3196 29.3421 18.5874 29.8432 18.696 30.3888C18.8045 30.9344 18.7488 31.4999 18.5359 32.0138C18.323 32.5277 17.9626 32.967 17.5 33.276C17.0375 33.585 16.4938 33.75 15.9375 33.75C15.1916 33.75 14.4762 33.4537 13.9488 32.9262C13.4213 32.3988 13.125 31.6834 13.125 30.9375ZM41.25 30.9375C41.25 30.3812 41.415 29.8375 41.724 29.375C42.033 28.9124 42.4723 28.552 42.9862 28.3391C43.5001 28.1262 44.0656 28.0705 44.6112 28.179C45.1568 28.2876 45.6579 28.5554 46.0512 28.9488C46.4446 29.3421 46.7124 29.8432 46.821 30.3888C46.9295 30.9344 46.8738 31.4999 46.6609 32.0138C46.448 32.5277 46.0876 32.967 45.625 33.276C45.1625 33.585 44.6188 33.75 44.0625 33.75C43.3166 33.75 42.6012 33.4537 42.0738 32.9262C41.5463 32.3988 41.25 31.6834 41.25 30.9375Z"
                                            fill="black" />
                                    </svg>',
                    'label' => 'Optional private tour vehicle',
                ],
                [
                    'icon' => '<svg width="32" height="32" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M30 34.3C28.275 33.275 27.5 32.065 27.5 31.25M30 34.3V50H21.25L25 45L22.5 33.75C15 33.75 11.25 25 11.25 20H7.5C6.83696 20 6.20107 19.7366 5.73223 19.2678C5.26339 18.7989 5 18.163 5 17.5C5 16.1739 5.52678 14.9021 6.46447 13.9645C7.40215 13.0268 8.67392 12.5 10 12.5H13.75L14.42 11.495C14.8827 10.8155 15.5948 10.3461 16.4017 10.1888C17.2085 10.0315 18.0448 10.1989 18.7289 10.6547C19.413 11.1106 19.8895 11.818 20.055 12.6232C20.2204 13.4284 20.0614 14.2664 19.6125 14.955L18.75 16.25C18.3325 17.9175 18.25 21.5 21.25 22.5C22.9175 22.9175 26.5 22.5 27.5 17.5C28.75 13.75 31.25 7.5 36.25 7.5C40.29 7.5 41.065 13.21 45.825 17.3825C48.085 19.3575 50 21.945 50 24.945V50H42.5L45 45L43.75 35.5725C39.4825 36.8875 33.8575 36.595 30 34.3ZM48.2475 20C48.2475 20 55 21.25 55 30"
                                        stroke="black" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>',
                    'label' => 'Animal feeding & interaction areas',
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" color="#000000"
                                    fill="none">
                                    <path d="M12 22L10 16H2L4 22H12ZM12 22H16" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path
                                        d="M12 13V12.5C12 10.6144 12 9.67157 11.4142 9.08579C10.8284 8.5 9.88562 8.5 8 8.5C6.11438 8.5 5.17157 8.5 4.58579 9.08579C4 9.67157 4 10.6144 4 12.5V13"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path
                                        d="M19 13C19 14.1046 18.1046 15 17 15C15.8954 15 15 14.1046 15 13C15 11.8954 15.8954 11 17 11C18.1046 11 19 11.8954 19 13Z"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M10 4C10 5.10457 9.10457 6 8 6C6.89543 6 6 5.10457 6 4C6 2.89543 6.89543 2 8 2C9.10457 2 10 2.89543 10 4Z"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                    <path d="M14 17.5H20C21.1046 17.5 22 18.3954 22 19.5V20C22 21.1046 21.1046 22 20 22H19"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                </svg>',
                    'label' => 'Knowledgeable guides',
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" color="#000000"
                                        fill="none">
                                        <path
                                            d="M19.0398 10.3679C17.9251 9.7936 17.7602 9.33788 18.1319 8.17618C18.3274 7.56515 18.9174 6.39175 18.4745 5.76736C17.8935 4.94821 16.5388 5.63909 15.8237 5.86792C14.6294 6.25004 14.1906 6.04435 13.6319 4.96008C13.3117 4.33848 12.8801 3.00008 11.9998 3.00008C11.1194 3.00008 10.6878 4.33848 10.3676 4.96008C9.80895 6.04435 9.37015 6.25004 8.17585 5.86792C7.46067 5.63909 6.10601 4.94821 5.52499 5.76736C5.08211 6.39175 5.67208 7.56515 5.86759 8.17618C6.23928 9.33788 6.07445 9.7936 4.95975 10.3679C4.33819 10.6881 2.99986 11.1197 2.99976 12C2.99965 12.8804 4.33812 13.312 4.95975 13.6323C6.07445 14.2066 6.23928 14.6623 5.86759 15.824C5.65428 16.4906 5.0124 17.7434 5.63737 18.3656C6.26014 18.9857 7.51055 18.3451 8.17585 18.1322C9.37015 17.7501 9.80895 17.9558 10.3676 19.0401C10.6878 19.6617 11.1194 21.0001 11.9998 21.0001C12.8801 21.0001 13.3117 19.6617 13.6319 19.0401C14.1906 17.9558 14.6294 17.7501 15.8237 18.1322C16.489 18.3451 17.7394 18.9857 18.3621 18.3656C18.9871 17.7434 18.3452 16.4906 18.1319 15.824C17.7602 14.6623 17.9251 14.2066 19.0398 13.6323C19.6614 13.312 20.9999 12.8804 20.9998 12C20.9997 11.1197 19.6613 10.6881 19.0398 10.3679Z"
                                            stroke="#141B34" stroke-width="1.5" />
                                    </svg>',
                    'label' => 'Morning and sunset safaris available',
                ]
            ],
            'features_img' => "/images/featured/safari-tours-features.png",
            'features_bg' => "/images/featured/safari-tours-features-bg.png",
            'call_to_action_img' => "/images/featured/safari-tours-cta-img-bg.png",
            'call_to_action_bg' => "/images/featured/safari-tours-cta-bg.png",
            'call_to_action_fg_color' => "#000000",
            'call_to_action_title' => "Ready for Your Safari Adventure?",
            'call_to_action_description' => "Join us for an unforgettable journey through the wilderness of Saudi Arabia.",
            'call_to_action_img_1' => "https://www.nofaresorts.com/ver/tr/images/africanresortslider/Slider6.jpg",
            'call_to_action_img_2' => "https://halayallaimages-new.s3.me-south-1.amazonaws.com/images/venues/provider_venue_62e9446d1753e.jpg",
            'call_to_action_img_3' => "https://halayallaimages-new.s3.me-south-1.amazonaws.com/images/venues/provider_venue_62e940fb9f292.jpg",
            'open_time_title' => 'Open Daily',
            'open_time_value' => '8:00 AM – 5:30 PM',
            'show_all_ages' => true,
            'ticket_title' => "From SAR 150",
            'ticket_value' => "Per Person",
        ];
    }
}
