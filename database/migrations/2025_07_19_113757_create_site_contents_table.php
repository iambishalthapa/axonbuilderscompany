<?php

// database/migrations/xxxx_xx_xx_create_site_contents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteContentsTable extends Migration
{
    public function up()
    {
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->json('impact_stats')->nullable();  // e.g. {clients_served:250}
            $table->json('team')->nullable();          // e.g. [{name, role, image}]
            $table->json('contact')->nullable();       // e.g. {address, phone, email}
            $table->json('social_links')->nullable();  // e.g. {facebook, instagram, viber}
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('site_contents');
    }
}
