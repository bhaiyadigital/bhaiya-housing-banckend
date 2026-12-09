<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Content;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    function slug($key)
    {
        return $slug = strtolower(str_replace(' ', '-', $key));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $contents = [

            'hero' => [
                'title'             => ['label' => 'Title', 'required' => true],
                'name'              => ['label' => 'Section Name', 'required' => true],
                'short'             => ['label' => 'Short Description', 'required' => false],
                'img_path'          => ['label' => 'Image Background', 'recommended_size' => '1920 × 1080 px (16:9, Max: 2 MB)', 'required' => false],
                'img_paths'         => ['label' => 'Images', 'recommended_size' => '1200 × 800 px (3:2)', 'required' => false],
                'video_path'        => ['label' => 'Video', 'required' => false],
                'body'              => ['label' => 'Paragraph 1', 'required' => false],
                'body_2'            => ['label' => 'Paragraph 2', 'required' => false],
                'meta_title'        => ['label' => 'Meta Title', 'required' => false],
                'meta_description'  => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'     => ['label' => 'Meta Keywords', 'required' => false],
                'status'            => ['label' => 'Status', 'required' => true],
            ],
            'building-dreams-for-decades' => [
                'title'             => ['label' => 'Title',              'required' => true],
                'short'             => ['label' => 'Description',        'required' => true],
                'url'               => ['label' => 'Button URL',         'required' => false],
                'img_path'          => ['label' => 'Main Center Image',  'recommended_size' => '800 × 1000 px (Portrait 4:5)', 'required' => false],
                'img_paths'         => ['label' => 'Other Images (Top Right, Bottom Left, Middle)', 'recommended_size' => '600 × 400 px (Landscape 3:2)', 'required' => false],
                'meta_title'        => ['label' => 'Meta Title', 'required' => false],
                'meta_description'  => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'     => ['label' => 'Meta Keywords', 'required' => false],
                'status'            => ['label' => 'Status', 'required' => true],
            ],
            'project' => [
                'title'            => ['label' => 'Project Name', 'required' => true],
                'name'            => ['label' => 'slug', 'required' => false],
                'short'            => ['label' => 'Project Type (Residential/Commercial)', 'required' => true],
                'body_3'           => ['label' => 'Short Description', 'required' => false],
                'location'         => ['label' => 'Location/Address', 'required' => true],
                'body'             => ['label' => 'Description animated', 'required' => false],
                'body_2'           => ['label' => 'Description Box 2 animated', 'required' => false],
                'body_4'           => ['label' => 'Description static box', 'required' => false],
                'img_path'         => ['label' => 'Thumbnail Image',  'recommended_size' => '800 × 500 px (16:10, Max: 500 KB)', 'required' => true],
                'img_paths'         => ['label' => 'Multiple Image(1 main image,2-3 Gallary,3+ Slider', 'recommended_size' => '1200 × 800 px (3:2 Landscape)', 'required' => false],
                'video_path'        => ['label' => 'Video', 'required' => false],
                'extra'            => ['label' => 'Extra (JSON: status, featured, map_url)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'years-of-expertise' => [
                'title'              => ['label' => 'Top Title ', 'required' => true],
                'name'               => ['label' => 'Section Heading', 'required' => true],
                'body'               => ['label' => 'Left Description', 'required' => true],
                'body_2'             => ['label' => 'Right Description', 'required' => true],
                'img_path'           => ['label' => 'Top Center Image', 'recommended_size' => '800 × 600 px (4:3)', 'required' => false],
                'img_paths'          => ['label' => 'Other Images (Left Bottom, Right)', 'recommended_size' => '600 × 400 px (3:2)', 'required' => false],
                'short'              => ['label' => 'Left BG Text (e.g. Quality Construction)', 'required' => false],
                'location'           => ['label' => 'Right BG Text (e.g. Timely)', 'required' => false],
                'meta_title'         => ['label' => 'Meta Title', 'required' => false],
                'meta_description'   => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'      => ['label' => 'Meta Keywords', 'required' => false],
                'status'             => ['label' => 'Status', 'required' => true],
            ],
            'stories-of-satisfaction' => [
                'title'              => ['label' => 'Section Title (e.g. The stories of satisfaction)', 'required' => true],
                'body'               => ['label' => 'Bottom Left Description', 'required' => false],
                'img_path'           => ['label' => 'Bottom Left Image', 'recommended_size' => '1200 × 700 px (Landscape)', 'required' => false],
                'img_paths'          => ['label' => 'Bottom Right Image ([0])', 'recommended_size' => '800 × 600 px (4:3)', 'required' => false],
                'meta_title'         => ['label' => 'Meta Title', 'required' => false],
                'meta_description'   => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'      => ['label' => 'Meta Keywords', 'required' => false],
                'status'             => ['label' => 'Status', 'required' => true],
            ],

            'stories-item' => [
                'title'              => ['label' => 'Client Name (e.g. Md. Abu Nasar Ahmed)', 'required' => true],
                'name'               => ['label' => 'Designation (e.g. Job Holder)', 'required' => true],
                'body'               => ['label' => 'Testimonial Text', 'required' => true],
                'img_path'           => ['label' => 'Client Photo', 'recommended_size' => '300 × 300 px (Square 1:1, Max: 200 KB)', 'required' => false],
                'meta_title'         => ['label' => 'Meta Title', 'required' => false],
                'meta_description'   => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'      => ['label' => 'Meta Keywords', 'required' => false],
                'status'             => ['label' => 'Status', 'required' => true],
            ],
            'news' => [
                'title'            => ['label' => 'News Title', 'required' => true],
                'name'            => ['label' => 'Slug', 'required' => true],
                'img_path'         => ['label' => 'News Image', 'recommended_size' => '800 × 500 px (16:10)', 'required' => false],
                'body'             => ['label' => 'News Content', 'required' => false],
                'body_2'             => ['label' => 'News Content 2', 'required' => false],
                'short'            => ['label' => 'Read Time (e.g. 5)', 'required' => false],
                'start_date'       => ['label' => 'Publish Date', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],


            'events' => [
                'title'            => ['label' => 'Title', 'required' => true],
                'name'             => ['label' => 'Slug', 'required' => true],
                'location'         => ['label' => 'Location', 'required' => false],
                'short'            => ['label' => 'Map Link', 'required' => false],
                'start_date'       => ['label' => 'Start Date', 'required' => false],
                'end_date'         => ['label' => 'End Date', 'required' => false],
                'img_path'         => ['label' => 'Thumbnail', 'recommended_size' => '800 × 500 px (16:10)', 'required' => true],
                'img_paths'        => ['label' => 'Events Photos', 'recommended_size' => '1200 × 800 px (3:2)', 'required' => false],
                'body'             => ['label' => 'Details', 'required' => false],
                'body_2'           => ['label' => 'Details box 2', 'required' => false],
                'body_3'           => ['label' => 'Details box 3', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'partners' => [
                'title'            => ['label' => 'Section Title (e.g. Be a partner, be a patron)', 'required' => true],
                'body'             => ['label' => 'Landowner Box Description',                       'required' => true],
                'body_2'           => ['label' => 'Customer Box Description',                        'required' => true],
                'short'            => ['label' => 'Landowner Box Label (e.g. Contact as Landowner)', 'required' => true],
                'location'         => ['label' => 'Customer Box Label (e.g. Contact as Customer)',   'required' => true],
                'img_path'         => ['label' => 'Customer Box Background Image', 'recommended_size' => '800 × 600 px (4:3)', 'required' => false],
                'img_paths'         => ['label' => 'Landowner Box Background Image', 'recommended_size' => '800 × 600 px (4:3)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status',                                          'required' => true],
            ],

            // About page
            'mission_vision' => [
                'title'            => ['label' => 'Center Title (e.g. Building dreams, creating spaces.)', 'required' => true],
                'body'             => ['label' => 'Mission Description', 'required' => true],
                'body_2'           => ['label' => 'Vision Description', 'required' => true],
                'name'             => ['label' => 'Mission Label (e.g. Mission)', 'required' => false],
                'short'            => ['label' => 'Vision Label (e.g. Vision)', 'required' => false],
                'img_path'         => ['label' => 'Bg Image', 'recommended_size' => '1920 × 800 px (Landscape)', 'required' => false],
                'img_paths'        => ['label' => 'Other Images', 'recommended_size' => '600 × 400 px (3:2)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'history-timeline' => [
                'title'            => ['label' => 'Section Title (e.g. History Timeline)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

            'timeline-item' => [
                'title'            => ['label' => 'Year (e.g. 1972)', 'required' => true],
                'name'             => ['label' => 'Heading (e.g. Bhaiya Group)', 'required' => true],
                'short'             => ['label' => 'Description', 'required' => true],
                'img_path'         => ['label' => 'Year Image', 'recommended_size' => '600 × 400 px (3:2)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'leaders-message' => [
                'title'            => ['label' => 'Section Title (e.g. Message from leaders)', 'required' => true],
                'img_path'         => ['label' => 'Image Background', 'recommended_size' => '1920 × 900 px (16:9)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

            'leaders-message-item' => [
                'title'            => ['label' => 'Leader Name',        'required' => true],
                'name'             => ['label' => 'Designation',        'required' => true],
                'body'             => ['label' => 'Message',            'required' => true],
                'img_path'         => ['label' => 'Leader Photo', 'recommended_size' => '600 × 750 px (Portrait 4:5)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status',             'required' => true],
            ],
            'visionaries' => [
                'title'            => ['label' => 'Section Title (e.g. Meet the Visionaries)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

            'visionaries-item' => [
                'title'            => ['label' => 'Name',        'required' => true],
                'name'             => ['label' => 'Designation', 'required' => true],
                'img_path'         => ['label' => 'Photo', 'recommended_size' => '500 × 600 px (Portrait)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status',      'required' => true],
            ],
            'about-bhaiya' => [
                'title'            => ['label' => 'Title (e.g. About Bhaiya Housing)',  'required' => true],
                'short'             => ['label' => 'Paragraph 1', 'required' => true],
                'body'             => ['label' => 'Paragraph 2', 'required' => false],
                'img_path'         => ['label' => 'Left Image', 'recommended_size' => '800 × 1000 px (Portrait 4:5)', 'required' => false],
                'img_paths'        => ['label' => 'Other Images ([0] Right)', 'recommended_size' => '1000 × 700 px (Landscape)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'about-bhaiya-group' => [
                'title'            => ['label' => 'Title (e.g. About Bhaiya Housing Group)', 'required' => true],
                'body'             => ['label' => 'Paragraph 1', 'required' => true],
                'body_2'           => ['label' => 'Paragraph 2', 'required' => false],
                'img_path'         => ['label' => 'Cover Image', 'recommended_size' => '1200 × 700 px (Landscape)', 'required' => false],
                'img_paths'        => ['label' => 'Other Images ([0] Overflow image)', 'recommended_size' => '800 × 600 px (4:3)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            //others concern
            'other-concern' => [
                'title'            => ['label' => 'Title', 'required' => false],
                'short'            => ['label' => 'Paragraph 1', 'required' => true],
                'body'             => ['label' => 'Paragraph 2', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'other-logo' => [
                'title'            => ['label' => 'Title', 'required' => false],
                'img_path'         => ['label' => 'Image', 'recommended_size' => '300 × 200 px (PNG / WebP)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            //career
            'career-overview' => [
                'title'            => ['label' => 'Title', 'required' => false],
                'short'            => ['label' => 'Paragraph 1', 'required' => true],
                'body'             => ['label' => 'Paragraph 2', 'required' => false],
                'body_2'           => ['label' => 'Bottom Paragraph', 'required' => false],
                'img_path'         => ['label' => 'Left Small Image', 'recommended_size' => '600 × 800 px (Portrait 3:4)', 'required' => false],
                'img_paths'        => ['label' => 'Right Large Image', 'recommended_size' => '1000 × 700 px (Landscape)', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],
            'job-position' => [
                'title'             => ['label' => 'Job Title (e.g. Sales Executive)', 'required' => true],
                'name'              => ['label' => 'Slug (e.g. sales-executive)', 'required' => true],
                'short'             => ['label' => 'Job Description', 'required' => true],
                'body'              => ['label' => 'Full Details (Summary, Responsibilities, Qualifications, Benefits)', 'required' => false],
                'body_4'            => ['label' => 'Department (e.g. Sales & Marketing)', 'type' => 'text', 'required' => false],
                'location'          => ['label' => 'Location', 'required' => false],
                'body_2'            => ['label' => 'Job Type (e.g. Full Time)', 'required' => false],
                'body_3'            => ['label' => 'Experience (e.g. 2+ years)', 'required' => false],
                'meta_title'        => ['label' => 'Meta Title', 'required' => false],
                'meta_description'  => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'     => ['label' => 'Meta Keywords', 'required' => false],
                'status'            => ['label' => 'Status', 'required' => true],
            ],

            'contact-image' => [
                'title'    => ['label' => 'Title', 'required' => false],
                'img_path' => ['label' => 'Image', 'recommended_size' => '600 × 800 px (Portrait 3:4)', 'required' => true],
                'status'   => ['label' => 'Status', 'required' => true],
            ],

            'albums' => [
                'title'            => ['label' => 'Title', 'required' => true],
                'body'             => ['label' => 'Details', 'required' => true],
                'start_date'       => ['label' => 'Date', 'required' => true],
                'img_path'         => ['label' => 'Thumbnail', 'recommended_size' => '800 × 600 px (4:3)', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

            'gallery' => [
                'img_path' => ['label' => 'Thumbnail', 'recommended_size' => '800 × 600 px (4:3)', 'required' => true],
                'parent'   => ['label' => 'Select Parent', 'required' => true],
                'status'   => ['label' => 'Status', 'required' => true],
            ],

            'blogs' => [
                'title'            => ['label' => 'Title', 'required' => true],
                'name'             => ['label' => 'Slug', 'required' => true],
                'short'            => ['label' => 'Short Description', 'required' => true],
                'img_path'         => ['label' => 'Images', 'recommended_size' => '800 × 500 px (16:10)', 'required' => true],
                'body'             => ['label' => 'Description 1', 'required' => false],
                'body_2'           => ['label' => 'Description 2', 'required' => false],
                'body_3'           => ['label' => 'Description 3', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

            'pages' => [
                'title'  => ['label' => 'Title', 'required' => true],
                'name'   => ['label' => 'Slug', 'required' => true],
                'body'   => ['label' => 'Description', 'required' => true],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status' => ['label' => 'Status', 'required' => true],
            ],

            'office_location' => [
                'title'            => ['label' => 'Branch Name (e.g. Sylhet Branch)', 'required' => true],
                'name'             => ['label' => 'City (e.g. Sylhet, Dhaka, Narayanganj)', 'required' => true],
                'location'         => ['label' => 'Office Address', 'required' => true],
                'short'            => ['label' => 'Phone Numbers (e.g. 01700000000)', 'required' => false],
                'body'             => ['label' => 'Alternative Phone (e.g. 01800000000)', 'type' => 'text', 'required' => false],
                'body_2'           => ['label' => 'WhatsApp Number', 'type' => 'text', 'required' => false],
                'body_3'           => ['label' => 'Email Address', 'type' => 'text', 'required' => false],
                'body_4'           => ['label' => 'Office Hours (e.g. 10 AM - 7 PM)', 'type' => 'text', 'required' => false],
                'meta_title'       => ['label' => 'Off Day (e.g. Friday)', 'type' => 'text', 'required' => false],
                'url'              => ['label' => 'Google Maps Link (Get Direction)', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

            'social' => [
                'title'  => ['label' => 'Platform Name (e.g. WhatsApp)', 'required' => true],
                'url'    => ['label' => 'Social Link', 'required' => true],
                'short'   => ['label' => 'SVG Icon Code', 'required' => true],
                'extra'  => ['label' => 'Background Color (e.g. #25D366)', 'required' => false],
                'status' => ['label' => 'Status', 'required' => true],
            ],

            'settings' => [
                'title'    => ['label' => 'Site Name', 'required' => true],
                'name'     => ['label' => 'Slogan', 'required' => false],
                'img_path' => ['label' => 'Logo', 'recommended_size' => '250 × 80 px (Transparent PNG / WebP)', 'required' => false],
                'extra'    => ['label' => 'Hotline Number', 'required' => false],
                'short'    => ['label' => 'Email', 'required' => false],
                'location' => ['label' => '', 'required' => false],
                'body'     => ['label' => 'Head Office Address', 'required' => false],
                'body_2'   => ['label' => 'Corporate Office Address', 'required' => false],
                'body_3'   => ['label' => 'Context Text', 'required' => false],
                'url'      => ['label' => 'Google Map Embed Link', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'   => ['label' => 'Status', 'required' => true],
            ],
            'location_map' => [
                'title'  => ['label' => 'Title', 'required' => true],
                'short'  => ['label' => 'Google Map Embed Link', 'required' => true],
                'status' => ['label' => 'Status', 'required' => true],
            ],
            'menu-image' => [
                'name'   => ['label' => 'Page Key (about, projects, concerns, career, events, contact)', 'required' => true],
                'img_path' => ['label' => 'Hover Image', 'recommended_size' => '600 × 800 px (Portrait 3:4)', 'required' => true],
                'status'   => ['label' => 'Status', 'required' => true],
            ],
            'meta_info' => [
                'title'            => ['label' => 'Page Name (e.g. Home Page)', 'required' => true],
                'name'             => ['label' => 'Page Slug', 'required' => true],
                'body'             => ['label' => 'Content Text', 'required' => false],
                'body_2'           => ['label' => 'Content Text 1', 'required' => false],
                'body_3'           => ['label' => 'Content Text 2', 'required' => false],
                'body_4'           => ['label' => 'Content Text 3', 'required' => false],
                'meta_title'       => ['label' => 'Meta Title', 'required' => false],
                'meta_description' => ['label' => 'Meta Description', 'required' => false],
                'meta_keywords'    => ['label' => 'Meta Keywords', 'required' => false],
                'status'           => ['label' => 'Status', 'required' => true],
            ],

        ];

        if (Schema::hasTable('contents')) {
        $allMeta = Content::where('type', 'meta_info')->where('status', 1)->get()->keyBy('name');
        View::share('allMeta', $allMeta);

        $menuImages = Content::where('type', 'menu-image')->where('status', 1)->orderBy('id')->get()->keyBy('name');
        View::share('menuImages', $menuImages);
        $setting = Content::where('type', 'settings')->where('status', 1)->latest()->first();
        $socials = Content::where('type', 'social')->where('status', 1)->latest()->get();
        $pages = Content::where('type', 'pages')->where('status', 1)->get();

        View::share('contents', $contents);
        View::share('setting', $setting);
        View::share('socials', $socials);
        View::share('pages', $pages);
        }
        Gate::define('admin-only', function (User $user) {
            return $user->email === 'admin@gmail.com';
        });

    }
}



