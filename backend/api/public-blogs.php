<?php
// Temporary public-blogs API that returns sample data without database connection
// This is for development testing - replace with actual database connection later

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Sample blog data based on the SQL dump
    $sampleBlogs = [
        [
            'id' => 25,
            'title' => 'The Ultimate Guide to Computer AMC Services in Pune – Why Your Business Needs Cybaem Tech',
            'slug' => 'computer-amc-services-in-pune',
            'excerpt' => 'Learn how Cybaem Tech\'s Computer AMC Services help Pune businesses reduce downtime, improve IT performance, and stay secure with SLA-based support, preventive maintenance, and complete IT infrastructure care.',
            'content' => '<p><strong>Computer AMC Services in Pune – Why Cybaem Tech Is the Trusted Partner for Businesses in 2025</strong></p><p>Every business today depends heavily on computers, laptops, internet connectivity, and IT systems. Whether you run a startup, SME, or an enterprise in Pune, even a small issue like a slow system or network failure can lead to downtime, loss of productivity, and unnecessary repair costs.</p><p><strong>This is exactly why Computer AMC (Annual Maintenance Contract)</strong> is no longer optional—it is a necessity. Cybaem Tech provides <strong>professional, affordable, and SLA-based Computer AMC services across Pune</strong>, helping businesses maintain a stable and high-performing IT environment throughout the year.</p>',
            'status' => 'published',
            'include_in_sitemap' => 1,
            'type' => 'Blog Post',
            'author' => 'Rohan Bhosale',
            'author_linkedin' => 'https://www.linkedin.com/in/rohanbhosale15/',
            'author_title' => 'CEO @ CybaemTech',
            'author_photo' => '/lovable-uploads/69272a45d837f.jpg',
            'featured_image' => '/lovable-uploads/6927f56f1d7bb.png',
            'views' => 85,
            'created_at' => '2025-11-24 06:12:35',
            'updated_at' => '2025-12-04 06:16:55',
            'tags' => 'Computer AMC, IT Maintenance, Pune IT Support, Cybaem Tech Services, Annual Maintenance Contract, IT Infrastructure, Remote IT Support, Managed IT Services'
        ],
        [
            'id' => 31,
            'title' => 'IT Infrastructure Management Best Practices for Growing Businesses',
            'slug' => 'it-infrastructure-management-best-practices',
            'excerpt' => 'Discover essential IT infrastructure management strategies that help growing businesses maintain reliable, secure, and scalable technology environments.',
            'content' => '<h1>IT Infrastructure Management Best Practices for Growing Businesses</h1><p>As businesses grow, their IT infrastructure needs become more complex. Proper management of IT resources is crucial for maintaining operational efficiency, ensuring data security, and supporting business scalability.</p><p>Key areas of focus include network management, server maintenance, data backup strategies, and cybersecurity protocols. Cybaem Tech provides comprehensive IT infrastructure management services to help businesses optimize their technology investments.</p>',
            'status' => 'published',
            'include_in_sitemap' => 1,
            'type' => 'Blog Post',
            'author' => 'Rohan Bhosale',
            'author_linkedin' => 'https://www.linkedin.com/in/rohanbhosale15/',
            'author_title' => 'CEO @ CybaemTech',
            'author_photo' => '/lovable-uploads/69272a45d837f.jpg',
            'featured_image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800&q=80',
            'views' => 42,
            'created_at' => '2025-12-01 10:30:00',
            'updated_at' => '2025-12-01 10:30:00',
            'tags' => 'IT Infrastructure, Business Technology, Network Management, Server Management, IT Support, Cybersecurity'
        ]
    ];

    if (isset($_GET['id'])) {
        // Get single blog post by ID
        $id = intval($_GET['id']);
        $post = null;
        foreach ($sampleBlogs as $blog) {
            if ($blog['id'] === $id) {
                $post = $blog;
                break;
            }
        }
        
        if ($post) {
            echo json_encode(['success' => true, 'data' => $post]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Post not found']);
        }
    } elseif (isset($_GET['slug'])) {
        // Get single blog post by slug
        $slug = $_GET['slug'];
        $post = null;
        foreach ($sampleBlogs as $blog) {
            if ($blog['slug'] === $slug) {
                $post = $blog;
                break;
            }
        }
        
        if ($post) {
            echo json_encode(['success' => true, 'data' => $post]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Post not found']);
        }
    } else {
        // Get all published blog posts
        echo json_encode(['success' => true, 'data' => $sampleBlogs]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
