<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDppaceQuestionnairesTable extends Migration
{
    public function up()
    {
        Schema::create('dppace_questionnaires', function (Blueprint $table) {
            $table->id();
            $table->string('position');
            $table->string('experience');
            $table->string('gender');
            $table->string('age_bracket');
            $table->string('education_level');
            
            // Usability and design ratings
            $table->tinyInteger('aud1');
            $table->tinyInteger('aud2');
            $table->tinyInteger('aud3');
            $table->tinyInteger('aud4');
            $table->text('usability_comment')->nullable();

            // Support for compliance
            $table->tinyInteger('sca1');
            $table->tinyInteger('sca2');
            $table->tinyInteger('sca3');
            $table->text('unnecessary_data_comment')->nullable();

            // Login & authentication
            $table->tinyInteger('laa1');
            $table->tinyInteger('laa2');
            $table->tinyInteger('laa3');
            $table->tinyInteger('laa4');

            // Compliance checklist & templates
            $table->tinyInteger('coc1');
            $table->tinyInteger('coc2');
            $table->tinyInteger('coc3');
            $table->tinyInteger('dppat1');
            $table->tinyInteger('dppat2');
            $table->tinyInteger('dppat3');
            $table->tinyInteger('dppat4');
            $table->text('template_comment')->nullable();

            // Legal Library
            $table->tinyInteger('lda1');
            $table->tinyInteger('lda2');
            $table->tinyInteger('lda3');

            // Education & quiz
            $table->tinyInteger('edu1');
            $table->tinyInteger('edu2');
            $table->tinyInteger('edu3');
            $table->text('understanding_comment')->nullable();
            $table->text('quiz_usefulness')->nullable();
            $table->text('badge_motivation')->nullable();

            // Forum
            $table->text('forum_feedback')->nullable();

            // DPPO Contact
            $table->text('dppo_contacted')->nullable();

            // Penalties
            $table->text('penalty_page_visit')->nullable();
            $table->text('penalty_avoided')->nullable();
            $table->text('penalty_default')->nullable();

            // Virtual rewards
            $table->tinyInteger('vre1');
            $table->tinyInteger('vre2');
            $table->tinyInteger('vre3');
            $table->text('unnecessary_feature')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dppace_questionnaires');
    }
}
