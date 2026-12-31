<?php
namespace Tests\Integration\Homepage;

use Coyote\Topic;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Legacy\Integration\BaseFixture\Forum\ModelsDriver;
use Tests\Legacy\Integration\BaseFixture\Server;

/**
 * In the topic lists of the rebranded homepage, a topic where only the
 * author takes part has a lonely single avatar next to it. Next to it,
 * visitors are invited to the topic to reply, so that the author gets an answer.
 */
class TopicReplyInvitationTest extends TestCase {
    use Server\Laravel\Transactional;
    use Server\Http;

    #[Test]
    public function topicWithOnlyItsAuthor_invitesToReply(): void {
        $topic = $this->newTopicWithParticipants(1);
        $this->laravel->get('/')
            ->assertOk()
            ->assertSeeInOrder([$this->replyButton($topic), 'Odpowiedz'], escape:false);
    }

    #[Test]
    public function topicWithDiscussion_doesNotInviteToReply(): void {
        $topic = $this->newTopicWithParticipants(2);
        $this->laravel->get('/')
            ->assertOk()
            ->assertDontSee($this->replyButton($topic), escape:false);
    }

    private function newTopicWithParticipants(int $participants): Topic {
        $topic = new ModelsDriver()->newTopicWithParticipantsReturn($participants);
        // homepage lists topics from a materialized view, refreshed periodically
        DB::statement('REFRESH MATERIALIZED VIEW topic_recent');
        return $topic;
    }

    private function replyButton(Topic $topic): string {
        $topicUrl = route('forum.topic', [$topic->forum->slug, $topic->id, $topic->slug]);
        return 'class="home-topic__reply" href="' . $topicUrl . '"';
    }
}
