<?php

declare(strict_types=1);

/**
 * The admin CRUD is generated from this map rather than from six near-identical
 * controllers. Each resource names its model, its permission, the columns shown
 * in the list, and the fields shown on the form.
 *
 * Field types: text, textarea, richtext, number, money, date, select, multiselect,
 *              checkbox, image, gallery, list, repeater, slug, tags.
 */

use App\Models\Banner;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Package;
use App\Models\Post;
use App\Models\Testimonial;

return [

    /* ------------------------------------------------------- destinations */
    'destinations' => [
        'model'      => Destination::class,
        'permission' => 'destinations',
        'label'      => 'Destinations',
        'singular'   => 'Destination',
        'icon'       => 'map-pin',
        'public_url' => '/destinations/{slug}',
        'search'     => ['name', 'country', 'city', 'summary'],
        'order'      => 'sort_order ASC, name ASC',
        'filters'    => [
            'region' => ['label' => 'Region', 'options' => Destination::REGIONS],
            'status' => ['label' => 'Status', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
        ],
        'columns' => [
            'image'      => ['label' => '', 'type' => 'thumb'],
            'name'       => ['label' => 'Name', 'type' => 'title', 'sub' => 'country'],
            'region'     => ['label' => 'Region', 'type' => 'map', 'map' => Destination::REGIONS],
            'price_from' => ['label' => 'From', 'type' => 'money'],
            'views'      => ['label' => 'Views', 'type' => 'number'],
            'featured'   => ['label' => 'Featured', 'type' => 'toggle'],
            'status'     => ['label' => 'Status', 'type' => 'status'],
        ],
        'groups' => [
            'Basics' => [
                'name'          => ['label' => 'Name', 'type' => 'text', 'required' => true, 'hint' => 'How it appears everywhere on the site.'],
                'slug'          => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'name', 'hint' => 'Changing this breaks existing links. Only do it before launch.'],
                'country'       => ['label' => 'Country', 'type' => 'text', 'required' => true],
                'city'          => ['label' => 'City or area', 'type' => 'text'],
                'region'        => ['label' => 'Region', 'type' => 'select', 'options' => Destination::REGIONS, 'required' => true],
                'summary'       => ['label' => 'Short description', 'type' => 'textarea', 'rows' => 3, 'hint' => 'One or two sentences. Shown on cards and in search results.'],
                'description'   => ['label' => 'Full description', 'type' => 'richtext', 'hint' => 'HTML. Use <h2> for headings and <p> for paragraphs.'],
            ],
            'Practical' => [
                'price_from'    => ['label' => 'Price from (NPR)', 'type' => 'money', 'hint' => 'Leave at 0 to show the lowest package price automatically.'],
                'duration_days' => ['label' => 'Typical trip length (days)', 'type' => 'number'],
                'best_time'     => ['label' => 'Best time to visit', 'type' => 'text', 'placeholder' => 'October – November, March – April'],
                'highlights'    => ['label' => 'Highlights', 'type' => 'list', 'hint' => 'One per line.'],
                'tags'          => ['label' => 'Tags', 'type' => 'tags'],
            ],
            'Media' => [
                'image'   => ['label' => 'Main image', 'type' => 'image'],
                'gallery' => ['label' => 'Gallery', 'type' => 'gallery'],
            ],
            'Publishing' => [
                'status'     => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
                'featured'   => ['label' => 'Feature on the homepage', 'type' => 'checkbox'],
                'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'hint' => 'Lower numbers come first.'],
            ],
            'Search engines' => [
                'meta_title'       => ['label' => 'Meta title', 'type' => 'text', 'maxlength' => 70, 'hint' => 'Up to about 60 characters. Leave blank to build one from the name.'],
                'meta_description' => ['label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'maxlength' => 180, 'hint' => 'Up to about 155 characters.'],
            ],
        ],
    ],

    /* ----------------------------------------------------------- packages */
    'packages' => [
        'model'      => Package::class,
        'permission' => 'packages',
        'label'      => 'Packages',
        'singular'   => 'Package',
        'icon'       => 'compass',
        'public_url' => '/packages/{slug}',
        'search'     => ['title', 'subtitle', 'location_label', 'summary'],
        'order'      => 'featured DESC, sort_order ASC, id DESC',
        'filters'    => [
            'category' => ['label' => 'Category', 'options' => 'package_categories'],
            'status'   => ['label' => 'Status', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
        ],
        'columns' => [
            'image'         => ['label' => '', 'type' => 'thumb'],
            'title'         => ['label' => 'Package', 'type' => 'title', 'sub' => 'location_label'],
            'category'      => ['label' => 'Category', 'type' => 'map', 'map' => 'package_categories'],
            'duration_days' => ['label' => 'Days', 'type' => 'number'],
            'price'         => ['label' => 'Price', 'type' => 'money'],
            'views'         => ['label' => 'Views', 'type' => 'number'],
            'featured'      => ['label' => 'Featured', 'type' => 'toggle'],
            'status'        => ['label' => 'Status', 'type' => 'status'],
        ],
        'groups' => [
            'Basics' => [
                'title'          => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'slug'           => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
                'subtitle'       => ['label' => 'Subtitle', 'type' => 'text', 'hint' => 'A single evocative line under the title.'],
                'category'       => ['label' => 'Category', 'type' => 'select', 'options' => 'package_categories', 'required' => true],
                'destination_id' => ['label' => 'Destination', 'type' => 'select', 'options' => 'destinations', 'empty' => 'Not tied to one destination'],
                'location_label' => ['label' => 'Location label', 'type' => 'text', 'placeholder' => 'Solukhumbu, Nepal'],
                'summary'        => ['label' => 'Short summary', 'type' => 'textarea', 'rows' => 3],
                'description'    => ['label' => 'Full description', 'type' => 'richtext'],
            ],
            'Pricing' => [
                'price'            => ['label' => 'Price per person (NPR)', 'type' => 'money', 'required' => true],
                'old_price'        => ['label' => 'Price before discount (NPR)', 'type' => 'money', 'hint' => 'Only fill this in if the discount is genuine. It is shown struck through.'],
                'discount_percent' => ['label' => 'Discount %', 'type' => 'number'],
                'valid_until'      => ['label' => 'Offer valid until', 'type' => 'date', 'hint' => 'Required for a discount to show. After this date the offer disappears by itself.'],
            ],
            'The trip' => [
                'duration_days'   => ['label' => 'Days', 'type' => 'number', 'required' => true],
                'duration_nights' => ['label' => 'Nights', 'type' => 'number'],
                'group_size'      => ['label' => 'Group size', 'type' => 'text', 'placeholder' => '2 – 12 travellers'],
                'difficulty'      => ['label' => 'Difficulty', 'type' => 'select', 'options' => 'package_difficulties'],
                'best_season'     => ['label' => 'Best season', 'type' => 'text'],
                'departure_city'  => ['label' => 'Departs from', 'type' => 'text'],
                'itinerary'       => ['label' => 'Day-by-day itinerary', 'type' => 'repeater', 'fields' => [
                    'day'    => 'Day number',
                    'title'  => 'Day title',
                    'detail' => 'What happens',
                    'stay'   => 'Where they stay',
                    'meals'  => 'Meals included',
                ]],
                'inclusions'  => ['label' => 'What is included', 'type' => 'list', 'hint' => 'One per line. Be specific — this is the list people hold you to.'],
                'exclusions'  => ['label' => 'What is not included', 'type' => 'list', 'hint' => 'One per line. Leaving something off here causes arguments later.'],
                'highlights'  => ['label' => 'Highlights', 'type' => 'list'],
                'faqs'        => ['label' => 'Questions and answers', 'type' => 'repeater', 'fields' => ['q' => 'Question', 'a' => 'Answer']],
                'tags'        => ['label' => 'Tags', 'type' => 'tags'],
            ],
            'Media' => [
                'image'   => ['label' => 'Main image', 'type' => 'image'],
                'gallery' => ['label' => 'Gallery', 'type' => 'gallery'],
            ],
            'Reputation' => [
                'rating'        => ['label' => 'Average rating', 'type' => 'number', 'step' => '0.1', 'max' => 5, 'hint' => 'Only publish a rating you can evidence from real reviews.'],
                'reviews_count' => ['label' => 'Number of reviews', 'type' => 'number'],
            ],
            'Publishing' => [
                'status'     => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
                'featured'   => ['label' => 'Feature on the homepage', 'type' => 'checkbox'],
                'trending'   => ['label' => 'Mark as trending', 'type' => 'checkbox'],
                'sort_order' => ['label' => 'Sort order', 'type' => 'number'],
            ],
            'Search engines' => [
                'meta_title'       => ['label' => 'Meta title', 'type' => 'text', 'maxlength' => 70],
                'meta_description' => ['label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'maxlength' => 180],
            ],
        ],
    ],

    /* -------------------------------------------------------- experiences */
    'experiences' => [
        'model'      => Experience::class,
        'permission' => 'experiences',
        'label'      => 'Experiences',
        'singular'   => 'Experience',
        'icon'       => 'sparkles',
        'public_url' => '/experiences/{slug}',
        'search'     => ['title', 'subtitle', 'summary'],
        'order'      => 'sort_order ASC, id ASC',
        'filters'    => ['status' => ['label' => 'Status', 'options' => ['published' => 'Published', 'draft' => 'Draft']]],
        'columns' => [
            'image'      => ['label' => '', 'type' => 'thumb'],
            'title'      => ['label' => 'Experience', 'type' => 'title', 'sub' => 'subtitle'],
            'sort_order' => ['label' => 'Order', 'type' => 'number'],
            'status'     => ['label' => 'Status', 'type' => 'status'],
        ],
        'groups' => [
            'Basics' => [
                'title'        => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'slug'         => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
                'subtitle'     => ['label' => 'Subtitle', 'type' => 'text'],
                'icon'         => ['label' => 'Icon', 'type' => 'select', 'options' => 'icons'],
                'summary'      => ['label' => 'Short summary', 'type' => 'textarea', 'rows' => 3],
                'description'  => ['label' => 'Full description', 'type' => 'richtext'],
                'highlights'   => ['label' => 'Highlights', 'type' => 'list'],
                'destinations' => ['label' => 'Related destination slugs', 'type' => 'list', 'hint' => 'One slug per line, e.g. everest-region'],
            ],
            'Media' => ['image' => ['label' => 'Image', 'type' => 'image']],
            'Publishing' => [
                'status'     => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
                'sort_order' => ['label' => 'Sort order', 'type' => 'number'],
            ],
            'Search engines' => [
                'meta_title'       => ['label' => 'Meta title', 'type' => 'text', 'maxlength' => 70],
                'meta_description' => ['label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'maxlength' => 180],
            ],
        ],
    ],

    /* ------------------------------------------------------- testimonials */
    'testimonials' => [
        'model'      => Testimonial::class,
        'permission' => 'testimonials',
        'label'      => 'Testimonials',
        'singular'   => 'Testimonial',
        'icon'       => 'star',
        'search'     => ['name', 'content', 'trip'],
        'order'      => 'sort_order ASC, id DESC',
        'filters'    => ['status' => ['label' => 'Status', 'options' => ['approved' => 'Approved', 'pending' => 'Pending', 'rejected' => 'Rejected']]],
        'notice'     => 'Only publish feedback a real customer actually gave you, and keep the email or message it came from. Inventing reviews is dishonest and, in most markets, unlawful.',
        'columns' => [
            'name'     => ['label' => 'Reviewer', 'type' => 'title', 'sub' => 'location'],
            'rating'   => ['label' => 'Rating', 'type' => 'rating'],
            'trip'     => ['label' => 'Trip', 'type' => 'text'],
            'featured' => ['label' => 'Featured', 'type' => 'toggle'],
            'status'   => ['label' => 'Status', 'type' => 'status'],
        ],
        'groups' => [
            'The review' => [
                'name'        => ['label' => 'Reviewer name', 'type' => 'text', 'required' => true],
                'location'    => ['label' => 'City', 'type' => 'text'],
                'country'     => ['label' => 'Country', 'type' => 'text'],
                'rating'      => ['label' => 'Rating out of 5', 'type' => 'number', 'step' => '0.5', 'max' => 5, 'required' => true],
                'title'       => ['label' => 'Headline', 'type' => 'text'],
                'content'     => ['label' => 'What they said', 'type' => 'textarea', 'rows' => 5, 'required' => true],
                'trip'        => ['label' => 'Which trip', 'type' => 'text'],
                'travel_date' => ['label' => 'When they travelled', 'type' => 'text', 'placeholder' => 'March 2026'],
                'avatar'      => ['label' => 'Photo', 'type' => 'image', 'hint' => 'Optional, and only with their permission. Left blank, we show their initials.'],
            ],
            'Publishing' => [
                'status'     => ['label' => 'Status', 'type' => 'select', 'options' => ['approved' => 'Approved', 'pending' => 'Pending', 'rejected' => 'Rejected']],
                'featured'   => ['label' => 'Feature this one', 'type' => 'checkbox'],
                'sort_order' => ['label' => 'Sort order', 'type' => 'number'],
            ],
        ],
    ],

    /* --------------------------------------------------------------- blog */
    'blog' => [
        'model'      => Post::class,
        'permission' => 'blog',
        'label'      => 'Blog',
        'singular'   => 'Article',
        'icon'       => 'file-text',
        'public_url' => '/blog/{slug}',
        'search'     => ['title', 'excerpt', 'content'],
        'order'      => 'published_at DESC, id DESC',
        'filters'    => [
            'category' => ['label' => 'Category', 'options' => Post::CATEGORIES],
            'status'   => ['label' => 'Status', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
        ],
        'columns' => [
            'image'        => ['label' => '', 'type' => 'thumb'],
            'title'        => ['label' => 'Article', 'type' => 'title', 'sub' => 'author'],
            'category'     => ['label' => 'Category', 'type' => 'map', 'map' => Post::CATEGORIES],
            'published_at' => ['label' => 'Published', 'type' => 'date'],
            'views'        => ['label' => 'Views', 'type' => 'number'],
            'status'       => ['label' => 'Status', 'type' => 'status'],
        ],
        'groups' => [
            'The article' => [
                'title'        => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'slug'         => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
                'category'     => ['label' => 'Category', 'type' => 'select', 'options' => Post::CATEGORIES, 'required' => true],
                'excerpt'      => ['label' => 'Standfirst', 'type' => 'textarea', 'rows' => 3, 'hint' => 'The line under the headline. Also used as the meta description if you leave that blank.'],
                'content'      => ['label' => 'Body', 'type' => 'richtext', 'rows' => 24, 'hint' => 'HTML. <h2> for sections, <p> for paragraphs, <ul><li> for lists.'],
                'tags'         => ['label' => 'Tags', 'type' => 'tags'],
                'author'       => ['label' => 'Author', 'type' => 'text'],
                'read_minutes' => ['label' => 'Reading time (minutes)', 'type' => 'number', 'hint' => 'Leave 0 and we will work it out from the word count.'],
            ],
            'Media' => ['image' => ['label' => 'Header image', 'type' => 'image']],
            'Publishing' => [
                'status'       => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
                'published_at' => ['label' => 'Publish date', 'type' => 'datetime', 'hint' => 'A future date keeps it hidden until then.'],
                'featured'     => ['label' => 'Feature this article', 'type' => 'checkbox'],
            ],
            'Search engines' => [
                'meta_title'       => ['label' => 'Meta title', 'type' => 'text', 'maxlength' => 70],
                'meta_description' => ['label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'maxlength' => 180],
            ],
        ],
    ],

    /* ------------------------------------------------------------ banners */
    'banners' => [
        'model'      => Banner::class,
        'permission' => 'banners',
        'label'      => 'Banners',
        'singular'   => 'Banner',
        'icon'       => 'image',
        'search'     => ['title', 'subtitle'],
        'order'      => 'placement ASC, sort_order ASC',
        'filters'    => [
            'placement' => ['label' => 'Placement', 'options' => Banner::PLACEMENTS],
            'status'    => ['label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
        ],
        'columns' => [
            'image'     => ['label' => '', 'type' => 'thumb'],
            'title'     => ['label' => 'Banner', 'type' => 'title', 'sub' => 'subtitle'],
            'placement' => ['label' => 'Placement', 'type' => 'map', 'map' => Banner::PLACEMENTS],
            'ends_at'   => ['label' => 'Ends', 'type' => 'date'],
            'status'    => ['label' => 'Status', 'type' => 'status'],
        ],
        'groups' => [
            'Content' => [
                'title'     => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'subtitle'  => ['label' => 'Subtitle', 'type' => 'textarea', 'rows' => 2],
                'image'     => ['label' => 'Image', 'type' => 'image', 'hint' => 'Hero slides want a wide, high-resolution photo — 1800px or more across.'],
                'link_url'  => ['label' => 'Link', 'type' => 'text', 'placeholder' => '/packages/everest-base-camp-trek-14-days'],
                'link_text' => ['label' => 'Button text', 'type' => 'text'],
            ],
            'Placement & schedule' => [
                'placement'  => ['label' => 'Where it appears', 'type' => 'select', 'options' => Banner::PLACEMENTS, 'required' => true],
                'status'     => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
                'starts_at'  => ['label' => 'Show from', 'type' => 'date', 'hint' => 'Leave blank to start immediately.'],
                'ends_at'    => ['label' => 'Show until', 'type' => 'date', 'hint' => 'Leave blank to run indefinitely. Promotional banners should always have an end date.'],
                'sort_order' => ['label' => 'Sort order', 'type' => 'number'],
            ],
        ],
    ],
];
