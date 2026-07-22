namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PortalController extends Controller
{
    // Menampilkan halaman depan (Daftar Berita)
    public function index()
    {
        // Ambil berita 'published', urutkan dari terbaru, beri pagination (9 berita per halaman)
        $posts = Post::where('status', 'published')
                     ->with('category', 'user')
                     ->latest()
                     ->paginate(9);

        return view('portal.index', compact('posts'));
    }

    // Menampilkan halaman baca selengkapnya (Detail Berita)
    public function show($slug)
    {
        // Cari berita berdasarkan slug dan harus 'published'
        $post = Post::where('slug', $slug)
                    ->where('status', 'published')
                    ->firstOrFail();

        return view('portal.show', compact('post'));
    }
}
