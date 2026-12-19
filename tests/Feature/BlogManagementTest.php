<?php
namespace Tests\Feature;
use App\Models\{User,BlogPost};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class BlogManagementTest extends TestCase
{
    use RefreshDatabase;
    public function test_admin_blog_lifecycle_and_visibility(): void
    {
        $admin=User::factory()->create(['role'=>'admin','status'=>'active']);
        $client=User::factory()->create(['role'=>'client','status'=>'active']);
        $data=['title'=>'Original automation guide','slug'=>'original-automation-guide','excerpt'=>'Practical automation steps.','content'=>"## Steps\n\nUseful content. <script>alert(1)</script> [bad](javascript:alert(1))",'category'=>'Automation','tags'=>'Workflow, CRM','meta_title'=>'Automation guide','meta_description'=>'Learn about automation.','focus_keyword'=>'workflow automation','status'=>'draft'];
        $this->actingAs($client)->get('/admin/blog')->assertForbidden();
        $this->actingAs($admin)->get('/admin/blog')->assertOk();
        $this->get('/admin/blog/create')->assertOk();
        $this->post('/admin/blog',$data)->assertRedirect();
        $post=BlogPost::where('slug',$data['slug'])->firstOrFail();
        $this->get(route('admin.blog.preview',$post))->assertOk()->assertDontSee('<script>alert(1)</script>',false);
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->put(route('admin.blog.update',$post),array_merge($data,['status'=>'published','published_at'=>now()->addDay()->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')]))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->put(route('admin.blog.update',$post),array_merge($data,['status'=>'published','published_at'=>now()->subMinute()->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')]))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('Useful content')->assertDontSee('<script>alert(1)</script>',false)->assertSee('BlogPosting');
        $this->get('/blog?q=Automation')->assertOk();
        $this->get('/blog/category/automation')->assertOk()->assertSee($post->title);
        $this->get('/blog/tag/workflow')->assertOk()->assertSee($post->title);
        $this->get('/sitemap.xml')->assertSee('/blog/'.$post->slug);
        $this->put(route('admin.blog.update',$post),array_merge($data,['status'=>'published','published_at'=>now()->subMinute()->timezone('Asia/Kolkata')->format('Y-m-d\TH:i'),'noindex'=>1]))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('noindex,follow');
        $this->get('/sitemap.xml')->assertDontSee('/blog/'.$post->slug);
        $this->patch(route('admin.blog.archive',$post))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/blog/'.$post->slug);
    }
    public function test_legacy_article_import_preserves_url(): void
    {
        $admin=User::factory()->create(['role'=>'admin','status'=>'active']);
        $this->actingAs($admin)->post('/admin/blog/import/website-launch-checklist')->assertRedirect();
        $this->get('/blog/website-launch-checklist')->assertOk()->assertSee('How the work connects');
        $this->assertDatabaseHas('blog_posts',['slug'=>'website-launch-checklist','status'=>'published']);
    }
}
