<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BookController extends Controller
{
    /**
     * Display the books library page.
     */
    public function index(Request $request)
    {
        $query = $request->get('q', 'medicine');
        $page = $request->get('page', 1);
        $limit = 24; // Increased from 20
        $offset = ($page - 1) * $limit;

        // Cache the API response for 1 hour to avoid hitting rate limits
        $cacheKey = "books_search_{$query}_{$page}";

        $books = Cache::remember($cacheKey, 3600, function () use ($query, $limit, $offset) {
            try {
                // Try multiple search strategies to get more results
                $searchQueries = $this->buildSearchQueries($query);
                $allBooks = [];

                foreach ($searchQueries as $searchQuery) {
                    $response = Http::timeout(15)->get('https://openlibrary.org/search.json', [
                        'q' => $searchQuery,
                        'fields' => 'key,title,author_name,first_publish_year,cover_i,subject,publisher,language,number_of_pages_median,ia,ebook_access,isbn,cover_edition_key',
                        'limit' => 50, // Get more results to filter
                        'offset' => 0,
                        'sort' => 'new', // Try different sorting
                        'has_fulltext' => 'true' // Prefer books with full text
                    ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['docs'])) {
                            $allBooks = array_merge($allBooks, $data['docs']);
                        }
                    }

                    // Break if we have enough books
                    if (count($allBooks) >= $limit * 2) {
                        break;
                    }
                }

                // Filter and prioritize books with covers
                $booksWithCovers = [];
                $booksWithoutCovers = [];

                foreach ($allBooks as $book) {
                    // Skip books without titles
                    if (empty($book['title'])) continue;

                    // Add cover URL if available
                    if (!empty($book['cover_i'])) {
                        $book['cover_url'] = "https://covers.openlibrary.org/b/id/{$book['cover_i']}-L.jpg";
                        $booksWithCovers[] = $book;
                    } elseif (!empty($book['isbn'])) {
                        // Try to get cover by ISBN
                        $isbn = is_array($book['isbn']) ? $book['isbn'][0] : $book['isbn'];
                        $book['cover_url'] = "https://covers.openlibrary.org/b/isbn/{$isbn}-L.jpg";
                        $book['cover_i'] = 'isbn_' . $isbn;
                        $booksWithCovers[] = $book;
                    } else {
                        $booksWithoutCovers[] = $book;
                    }
                }

                // Combine books, prioritizing those with covers
                $finalBooks = array_merge($booksWithCovers, $booksWithoutCovers);

                // Remove duplicates by title
                $uniqueBooks = [];
                $seenTitles = [];
                foreach ($finalBooks as $book) {
                    $titleKey = strtolower(trim($book['title']));
                    if (!in_array($titleKey, $seenTitles)) {
                        $seenTitles[] = $titleKey;
                        $uniqueBooks[] = $book;
                    }
                }

                // Apply pagination
                $paginatedBooks = array_slice($uniqueBooks, $offset, $limit);

                return [
                    'numFound' => count($uniqueBooks),
                    'start' => $offset,
                    'docs' => $paginatedBooks
                ];

            } catch (\Exception $e) {
                Log::error('Open Library API Error: ' . $e->getMessage());
                // Return fallback data if API fails
                return $this->getFallbackBooks();
            }
        });

        // Get popular medical categories
        $categories = $this->getMedicalCategories();

        return view('books.index', compact('books', 'query', 'page', 'categories'));
    }

    /**
     * Search books by category
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $category = $request->get('category', '');

        if ($category) {
            $query = $category . ' ' . $query;
        }

        return redirect()->route('books.index', ['q' => trim($query)]);
    }

    /**
     * Build multiple search queries to get more diverse results
     */
    private function buildSearchQueries($query)
    {
        $queries = [];

        // Base query
        $queries[] = $query;

        // Add medical-specific terms if not already present
        if (stripos($query, 'medical') === false && stripos($query, 'medicine') === false) {
            $queries[] = $query . ' medicine';
            $queries[] = $query . ' medical';
        }

        // Add subject-specific searches
        $medicalSubjects = [
            'anatomy', 'physiology', 'pathology', 'pharmacology',
            'surgery', 'nursing', 'cardiology', 'neurology',
            'pediatrics', 'psychiatry', 'radiology', 'oncology'
        ];

        foreach ($medicalSubjects as $subject) {
            if (stripos($query, $subject) !== false) {
                $queries[] = "subject:{$subject}";
                $queries[] = "{$subject} textbook";
                $queries[] = "{$subject} handbook";
                break; // Only add one subject-specific search
            }
        }

        // If it's a general medical search, add specific medical queries
        if (in_array(strtolower($query), ['medical', 'medicine', 'health', 'healthcare'])) {
            $queries = [
                'medicine textbook',
                'medical handbook',
                'anatomy physiology',
                'clinical medicine',
                'medical diagnosis',
                'pharmacology drugs',
                'surgery surgical',
                'nursing care',
                'pathology disease',
                'medical education'
            ];
        }

        return array_unique($queries);
    }

    /**
     * Get medical book categories
     */
    private function getMedicalCategories()
    {
        return [
            [
                'name' => 'Anatomy',
                'query' => 'human anatomy medical',
                'icon' => 'M12 2l3.09 6.26L22 9l-5 4.87L18.18 22 12 18.27 5.82 22 7 13.87 2 9l6.91-.74L12 2z',
                'color' => 'blue',
                'count' => '150+'
            ],
            [
                'name' => 'Pharmacology',
                'query' => 'pharmacology drugs medicine',
                'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z',
                'color' => 'purple',
                'count' => '200+'
            ],
            [
                'name' => 'Nursing',
                'query' => 'nursing care patient',
                'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                'color' => 'green',
                'count' => '180+'
            ],
            [
                'name' => 'Surgery',
                'query' => 'surgery surgical procedures',
                'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
                'color' => 'red',
                'count' => '120+'
            ]
        ];
    }

    /**
     * Fallback books data if API fails
     */
    private function getFallbackBooks()
    {
        return [
            'numFound' => 12,
            'start' => 0,
            'docs' => [
                [
                    'key' => '/works/OL123456W',
                    'title' => 'Gray\'s Anatomy for Students',
                    'author_name' => ['Richard Drake', 'Wayne Vogl', 'Adam Mitchell'],
                    'first_publish_year' => 2019,
                    'cover_i' => 'anatomy_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=600&fit=crop',
                    'subject' => ['Anatomy', 'Medicine', 'Medical Education'],
                    'number_of_pages_median' => 1200,
                    'ia' => ['grays_anatomy_students']
                ],
                [
                    'key' => '/works/OL123457W',
                    'title' => 'Harrison\'s Principles of Internal Medicine',
                    'author_name' => ['Dennis Kasper', 'Anthony Fauci', 'Stephen Hauser'],
                    'first_publish_year' => 2018,
                    'cover_i' => 'harrison_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&h=600&fit=crop',
                    'subject' => ['Internal Medicine', 'Clinical Medicine'],
                    'number_of_pages_median' => 3000,
                    'ia' => ['harrisons_internal_medicine']
                ],
                [
                    'key' => '/works/OL123458W',
                    'title' => 'Robbins Basic Pathology',
                    'author_name' => ['Vinay Kumar', 'Abul Abbas', 'Jon Aster'],
                    'first_publish_year' => 2017,
                    'cover_i' => 'robbins_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=400&h=600&fit=crop',
                    'subject' => ['Pathology', 'Disease', 'Medical Education'],
                    'number_of_pages_median' => 950,
                    'ia' => ['robbins_pathology']
                ],
                [
                    'key' => '/works/OL123459W',
                    'title' => 'Goodman & Gilman\'s Pharmacology',
                    'author_name' => ['Laurence Brunton', 'Randa Hilal-Dandan', 'Bjorn Knollmann'],
                    'first_publish_year' => 2020,
                    'cover_i' => 'pharmacology_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=600&fit=crop',
                    'subject' => ['Pharmacology', 'Drug Therapy', 'Medicine'],
                    'number_of_pages_median' => 1400,
                    'ia' => ['goodman_gilman_pharmacology']
                ],
                [
                    'key' => '/works/OL123460W',
                    'title' => 'Netter\'s Atlas of Human Anatomy',
                    'author_name' => ['Frank Netter'],
                    'first_publish_year' => 2019,
                    'cover_i' => 'netter_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=400&h=600&fit=crop',
                    'subject' => ['Anatomy', 'Medical Illustration', 'Reference'],
                    'number_of_pages_median' => 672,
                    'ia' => ['netter_anatomy_atlas']
                ],
                [
                    'key' => '/works/OL123461W',
                    'title' => 'Fundamentals of Nursing',
                    'author_name' => ['Patricia Potter', 'Anne Perry', 'Patricia Stockert'],
                    'first_publish_year' => 2021,
                    'cover_i' => 'nursing_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?w=400&h=600&fit=crop',
                    'subject' => ['Nursing', 'Patient Care', 'Healthcare'],
                    'number_of_pages_median' => 1200,
                    'ia' => ['fundamentals_nursing']
                ],
                [
                    'key' => '/works/OL123462W',
                    'title' => 'Braunwald\'s Heart Disease',
                    'author_name' => ['Douglas Zipes', 'Peter Libby', 'Robert Bonow'],
                    'first_publish_year' => 2018,
                    'cover_i' => 'cardiology_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1628348068343-c6a848d2b6dd?w=400&h=600&fit=crop',
                    'subject' => ['Cardiology', 'Heart Disease', 'Medicine'],
                    'number_of_pages_median' => 2100,
                    'ia' => ['braunwald_heart_disease']
                ],
                [
                    'key' => '/works/OL123463W',
                    'title' => 'Campbell-Walsh Urology',
                    'author_name' => ['Alan Wein', 'Louis Kavoussi', 'Alan Partin'],
                    'first_publish_year' => 2020,
                    'cover_i' => 'urology_cover',
                    'cover_url' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=400&h=600&fit=crop',
                    'subject' => ['Urology', 'Surgery', 'Medicine'],
                    'number_of_pages_median' => 3500,
                    'ia' => ['campbell_walsh_urology']
                ]
            ]
        ];
    }
}
