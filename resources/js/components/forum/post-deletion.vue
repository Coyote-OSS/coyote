<template>
  <span>
    <vue-icon name="postDeleted"/>
    Post użytkownika
    <span v-if="post.user" :class="{'post-deletion-author--banned': authorBanned}" :title="authorBannedTitle">
      <vue-icon v-if="authorBanned" :name="authorBannedIcon" class="me-1"/>
      <vue-username :user="post.user"/>
    </span>
    <span v-else v-text="post.user_name"/>,
    napisany
    <vue-timeago :datetime="post.created_at"/>,
    <template v-if="deletedByAuthor">
       został <span class="post-deletion-word">usunięty</span> przez autora
      <vue-timeago :datetime="post.deleted_at"/>.
    </template>
    <template v-else>
      został <span class="post-deletion-word">usunięty</span>
      {{ ' ' }}
      <vue-timeago :datetime="post.deleted_at"/>
      <template v-if="post.deleter_name">
        {{ ' przez ' }}
        <strong>{{ post.deleter_name }}</strong>
      </template>
    </template>.
    <template v-if="post.delete_reason">
      Powód: {{ post.delete_reason }}.
    </template>
  </span>
</template>

<script lang="ts">
import {VueTimeAgo} from "../../plugins/timeago.js";
import VueIcon from "../icon";
import VueUserName from "../user-name.vue";

export default {
  name: 'post-deletion',
  components: {
    'vue-icon': VueIcon,
    'vue-timeago': VueTimeAgo,
    'vue-username': VueUserName,
  },
  props: {
    post: {type: Object, required: true},
  },
  computed: {
    authorBanned(): boolean {
      return !!this.post.user?.is_blocked;
    },
    authorBannedPermanently(): boolean {
      return !!this.post.user?.is_blocked_perm;
    },
    authorBannedIcon(): string {
      return this.authorBannedPermanently ? 'postDeletedAuthorBannedPermanently' : 'postDeletedAuthorBannedTemporarily';
    },
    authorBannedTitle(): string|undefined {
      if (!this.authorBanned) {
        return undefined;
      }
      return this.authorBannedPermanently
        ? 'Użytkownik został zbanowany na stałe.'
        : 'Użytkownik został zbanowany tymczasowo.';
    },
    deletedByAuthor(): boolean {
      return !!this.post.deleter_id && this.post.deleter_id === this.post.user_id;
    },
  },
};
</script>
