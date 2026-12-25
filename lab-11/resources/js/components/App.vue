<template>
    <div
        v-if="article !== null"
        class="news-notification"
        role="alert"
    >
        <button
            class="notification-close"
            type="button"
            aria-label="Закрыть уведомление"
            @click="article = null"
        >
            ×
        </button>

        <h3>Новая публикация</h3>

        <p>На сайте появилась новая статья:</p>

        <a
            :href="`/articles/${article.id}`"
            class="notification-link"
        >
            {{ article.title }}
        </a>
    </div>
</template>

<script>
export default {
    data() {
        return {
            article: null
        };
    },

    created() {
        window.Echo
            .channel('test')
            .listen('NewArticleEvent', (event) => {
                const article = event.article;

                if (
                    !article ||
                    !Number.isInteger(article.id) ||
                    article.id <= 0 ||
                    typeof article.title !== 'string'
                ) {
                    return;
                }

                this.article = article;
            });
    },

    beforeUnmount() {
        window.Echo.leave('test');
    }
};
</script>