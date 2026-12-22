<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Front;
use App\Models\Service;
use App\Models\LandingPage;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Yoga;
use App\Models\Event;
use App\Support\RobotsTxt;

class SitemapController extends Controller
{
    public function generate()
    {
        try {
            $staticUrls = [
                '/',
                '/about-us',
                '/gallery',
                '/trainers',
                '/contact',
                '/blog',
                '/retreat',
                '/workshop',
                '/teacher-training-course',
                '/yoga-center',
                '/become-yoga-trainer',
            ];

            $urls = [];
            $debugMessages = [];

            // Static pages
            foreach ($staticUrls as $url) {
                $urls[] = $this->formatUrl(url($url));
            }

            // Blog URLs (from `blog_slug`)
            $blogs = DB::table('blog')->where('status', 1)->select('blog_slug')->get();
            $debugMessages[] = 'Found ' . count($blogs) . ' blogs for sitemap';
            foreach ($blogs as $blog) {
                $urls[] = $this->formatUrl(url('/blog/' . $blog->blog_slug), '0.64');
            }

            // Blog category archives are public pages as well. Keep them in the
            // primary sitemap so search engines can discover them directly.
            $blogCategories = DB::table('blog_category')
                ->whereNotNull('category_slug')
                ->where('category_slug', '<>', '')
                ->select('category_slug')
                ->distinct()
                ->get();
            $debugMessages[] = 'Found ' . count($blogCategories) . ' blog categories for sitemap';
            foreach ($blogCategories as $category) {
                $urls[] = $this->formatUrl(url('/blog-category/' . $category->category_slug), '0.64');
            }

            // Public service category pages use concise root-level URLs, such
            // as /home-visit-yoga. These are distinct from service details.
            $serviceCategories = DB::table('service_category')
                ->whereNotNull('service_cat_slug')
                ->where('service_cat_slug', '<>', '')
                ->select('service_cat_slug')
                ->distinct()
                ->get();
            $debugMessages[] = 'Found ' . count($serviceCategories) . ' service categories for sitemap';
            foreach ($serviceCategories as $category) {
                $urls[] = $this->formatUrl(url('/' . ltrim($category->service_cat_slug, '/')), '0.90');
            }

            // Service detail URLs (from `service_slug`)
            $services = DB::table('service as a')
                ->join('service_category as b', 'b.service_cat_id', '=', 'a.service_category')
                ->whereNotNull('a.service_slug')
                ->where('a.service_slug', '<>', '')
                ->whereNotNull('b.service_cat_slug')
                ->where('b.service_cat_slug', '<>', '')
                ->select('a.service_slug', 'b.service_cat_slug')
                ->distinct()
                ->get();
            $debugMessages[] = 'Found ' . count($services) . ' services for sitemap';
            foreach ($services as $service) {
                $urls[] = $this->formatUrl(url('/' . $service->service_cat_slug . '/' . Service::publicServiceSlug($service->service_slug)), '0.80');
            }

            // Landing Pages (from `page_slug`)
            $cities = DB::table('new_landing_page')->where('is_published', true)->select('page_slug')->get();
            $debugMessages[] = 'Found ' . count($cities) . ' city pages for sitemap';
            foreach ($cities as $city) {
                $urls[] = $this->formatUrl(url('/city/' . $city->page_slug), '0.80');
            }

            // Workshop Pages (from `event`)
            $workshops = Event::where('category', 'Workshop')->where('status', 'On')->orderByDesc('id')->get();
            $debugMessages[] = 'Found ' . count($workshops) . ' workshops for sitemap';
            foreach ($workshops as $workshop) {
                $urls[] = $this->formatUrl(url('/workshop/' . $workshop->link), '0.80');
            }

            // TTC Pages (from `event`)
            $ttcEvents = Event::where('category', 'TTC')->where('status', 'On')->orderByDesc('id')->get();
            $debugMessages[] = 'Found ' . count($ttcEvents) . ' TTC events for sitemap';
            foreach ($ttcEvents as $ttc) {
                $urls[] = $this->formatUrl(url('/teacher-training-course/' . $ttc->link), '0.80');
            }

            // Retreat Pages (from `event`)
            $retreats = Event::where('category', 'Retreat')->where('status', 'On')->orderByDesc('id')->get();
            $debugMessages[] = 'Found ' . count($retreats) . ' retreats for sitemap';
            foreach ($retreats as $retreat) {
                $urls[] = $this->formatUrl(url('/retreat/' . $retreat->link), '0.80');
            }

            // Yoga centre detail pages
            $yogaCenters = DB::table('yoga_center')->whereNotNull('center_slug')->select('center_slug')->get();
            $debugMessages[] = 'Found ' . count($yogaCenters) . ' yoga centres for sitemap';
            foreach ($yogaCenters as $center) {
                $urls[] = $this->formatUrl(url('/yoga-center/' . $center->center_slug), '0.70');
            }

            // Trainer URLs (from API)
            $debugMessages[] = 'Fetching trainers from API...';
            $trainers = $this->getAllTrainers();
            $trainerCount = 0;
            
            foreach ($trainers as $trainer) {
                if (isset($trainer['id']) && !empty($trainer['id'])) {
                    try {
                        $urls[] = $this->formatUrl(url('/trainer/' . $trainer['id']), '0.60');
                        $trainerCount++;
                    } catch (\Exception $e) {
                        $debugMessages[] = 'Error adding trainer URL /trainer/' . $trainer['id'] . ': ' . $e->getMessage();
                    }
                }
            }
            
            $debugMessages[] = 'Added ' . $trainerCount . ' trainer URLs to sitemap';
            
            // Get session debug messages from trainer API call if any
            if (session()->has('debug_messages')) {
                $apiDebugMessages = session()->get('debug_messages');
                $debugMessages = array_merge($debugMessages, $apiDebugMessages);
                session()->forget('debug_messages');
            }

            // Render and save atomically. This prevents crawlers from receiving a
            // half-written XML document while an administrator regenerates it.
            $xml = view('sitemap.xml', compact('urls'))->render();
            $sitemapPath = public_path('sitemap.xml');
            $sitemapDirectory = dirname($sitemapPath);

            if (!is_dir($sitemapDirectory) || !is_writable($sitemapDirectory)) {
                throw new \RuntimeException('The public directory is not writable. Grant the web-server user write access to ' . $sitemapDirectory . '.');
            }

            $temporaryPath = $sitemapPath . '.tmp';
            File::put($temporaryPath, $xml, true);

            if (!File::exists($temporaryPath) || File::size($temporaryPath) === 0) {
                throw new \RuntimeException('The temporary sitemap file could not be written.');
            }

            File::move($temporaryPath, $sitemapPath, true);
            RobotsTxt::ensureSearchBotDirectives();

            // Verify the file was created and get statistics
            if (File::exists($sitemapPath)) {
                $sitemapContent = File::get($sitemapPath);
                $urlCount = substr_count($sitemapContent, '<url>');
                $trainerUrlCount = substr_count($sitemapContent, '/trainer/');
                $debugMessages[] = 'Sitemap generated with ' . $urlCount . ' total URLs (' . $trainerUrlCount . ' trainer URLs)';
                
                // Store sitemap stats and XML snippet in cache for preview section
                // Get first 10 URLs for preview (or less if fewer exist)
                $xmlSnippet = '';
                if (preg_match('/<urlset[^>]*>(.*?<\/url>){1,10}/s', $sitemapContent, $matches)) {
                    $xmlSnippet = $matches[0] . '...';
                    // Add closing tag if we have content
                    if (!empty($xmlSnippet)) {
                        $xmlSnippet .= "\n</urlset>";
                    }
                }
                
                \Cache::put('sitemap_stats', [
                    'total_urls' => $urlCount,
                    'trainer_urls' => $trainerUrlCount,
                    'updated_at' => now(),
                    'file_size' => round(strlen($sitemapContent) / 1024, 2) . ' KB',
                    'xml_snippet' => $xmlSnippet
                ], 60 * 24); // Cache for 24 hours
            } else {
                $debugMessages[] = 'ERROR: Sitemap file was not created!';
                return redirect()->back()->with('error', 'Sitemap generation failed! ' . implode(' | ', $debugMessages));
            }

            return redirect()->back()->with('success', 'Sitemap generated successfully! ' . implode(' | ', $debugMessages));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Sitemap generation failed: ' . $e->getMessage());
        }
    }

    private function formatUrl($loc, $priority = '0.80', $lastmod = null)
    {
        return [
            'loc' => $loc,
            // Omit lastmod when no reliable content-modification time exists.
            'lastmod' => $lastmod ? Carbon::parse($lastmod)->toAtomString() : null,
            'priority' => $priority,
        ];
    }
    
    /**
     * Fetch all trainers from the API
     *
     * @return array
     */
    private function getAllTrainers()
    {
        try {
            // Use the same API endpoint as in the GenerateSitemap command
            $api = 'https://crm.yogintra.com/api';
            $data = ['data' => ''];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $api . '/getTrainerSearchData');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            
            $debugMessages = [];
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $debugMessages[] = 'cURL Error: ' . curl_error($ch);
                curl_close($ch);
                // Store debug messages in session
                session()->flash('debug_messages', $debugMessages);
                return [];
            }

            curl_close($ch);

            $trainers = json_decode($response, true);
            
            if (is_array($trainers)) {
                $debugMessages[] = 'Found ' . count($trainers) . ' trainers for sitemap';
                // Store debug messages in session
                session()->flash('debug_messages', $debugMessages);
                return $trainers;
            }
            
            $debugMessages[] = 'Invalid response format from trainer API';
            // Store debug messages in session
            session()->flash('debug_messages', $debugMessages);
            return [];
        } catch (\Exception $e) {
            $debugMessages[] = 'Error fetching trainers: ' . $e->getMessage();
            // Store debug messages in session
            session()->flash('debug_messages', $debugMessages);
            return [];
        }
    }
}
