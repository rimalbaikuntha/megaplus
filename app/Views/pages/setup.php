<?php
/**
 * Shown when the app is running but its database is not ready — almost always
 * the first deployment, before the schema has been loaded.
 *
 * @var string $reason   'connection' or 'schema'
 * @var bool   $debug
 * @var string $detail   only filled in when debug is on
 * @var bool   $canAuto    true when AUTO_INSTALL would fix this
 * @var bool   $ephemeral  true when SQLite is configured on a throwaway disk
 */
?>
<div style="min-height:100vh;display:grid;place-items:center;padding:2rem;
            font:400 16px/1.65 'Plus Jakarta Sans',system-ui,sans-serif;
            background:#F5F8FA;color:#102A43">
  <div style="max-width:620px;background:#fff;border:1px solid rgba(16,42,67,.1);
              border-radius:18px;padding:clamp(1.6rem,4vw,2.6rem)">

    <p style="margin:0 0 .4rem;font-size:.72rem;letter-spacing:.14em;
              text-transform:uppercase;color:#E5AD4A;font-weight:800">
      Mega Plus Tours and Travels
    </p>

    <h1 style="margin:0 0 1rem;font:700 clamp(1.5rem,4vw,2rem)/1.2 Fraunces,Georgia,serif">
      Almost there — the database isn't connected yet
    </h1>

    <?php if (!empty($ephemeral)): ?>
      <p style="margin:0 0 1.2rem;color:#486581">
        The site is running, but it has no database to keep anything in. It is
        set to SQLite, which stores everything in a file next to the code — and
        this host deletes that file whenever it restarts the app, which it does
        whenever traffic goes quiet. Every inquiry a customer sent would vanish
        with it, so the site will not start until it has somewhere real to write.
      </p>
      <p style="margin:0 0 1.2rem;color:#486581">
        Point it at a MySQL database that lives somewhere else, and the rest of
        the configuration follows:
      </p>
    <?php else: ?>
      <p style="margin:0 0 1.2rem;color:#486581">
        <?= $reason === 'connection'
            ? 'The site is running, but it cannot reach its database.'
            : 'The site can reach its database, but the tables have not been created yet.' ?>
        Visitors are seeing this page too, so it is worth fixing before you share the address.
      </p>
    <?php endif; ?>

    <ol style="margin:0 0 1.4rem;padding-left:1.2rem;color:#334E68">
      <?php if (!empty($ephemeral)): ?>
        <li style="margin-bottom:.6rem">
          Create a MySQL database with any provider — put it in Singapore if
          the choice is offered, it is the closest region to Nepal.
        </li>
        <li style="margin-bottom:.6rem">
          In the host's environment variables set
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_DRIVER=mysql</code>
          with <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_HOST</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_PORT</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_DATABASE</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_USERNAME</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_PASSWORD</code>
          and <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_SSL=true</code>.
        </li>
        <li style="margin-bottom:.6rem">
          Add <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">SESSION_DRIVER=database</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">STORAGE_DRIVER=database</code> and
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">LOG_DRIVER=stderr</code> in the same place —
          sessions and uploaded images need somewhere lasting for the same reason.
        </li>
        <li style="margin-bottom:.6rem">
          Add <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">AUTO_INSTALL=true</code>,
          redeploy, and the first request will build the tables and load the
          starter content. Turn it off afterwards.
        </li>
      <?php elseif ($reason === 'connection'): ?>
        <li style="margin-bottom:.6rem">
          Check these environment variables on the host:
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_DRIVER</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_HOST</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_PORT</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_DATABASE</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_USERNAME</code>,
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_PASSWORD</code>.
        </li>
        <li style="margin-bottom:.6rem">
          Managed MySQL refuses plain connections — set
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">DB_SSL=true</code>.
        </li>
        <li style="margin-bottom:.6rem">
          Make sure the database allows connections from outside its own network.
        </li>
      <?php else: ?>
        <?php if (!empty($canAuto)): ?>
          <li style="margin-bottom:.6rem">
            <strong>Without a shell (Vercel and similar):</strong> add the
            environment variable
            <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">AUTO_INSTALL=true</code>
            and redeploy. The next request creates the tables and loads the
            starter content by itself. Switch it back off afterwards — it is
            ignored once the tables exist, but there is no reason to leave it on.
          </li>
        <?php endif; ?>
        <li style="margin-bottom:.6rem">
          From your own machine, with <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">.env</code>
          pointing at this same database, run
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">php database/install.php</code>.
        </li>
        <li style="margin-bottom:.6rem">
          Or import <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">database/schema.mysql.sql</code>
          in your provider's console, then run
          <code style="background:#F0F4F8;padding:.1rem .35rem;border-radius:5px">php database/install.php --seed-only</code>.
        </li>
      <?php endif; ?>
      <li>Reload this page. Nothing needs redeploying — the next request will just work.</li>
    </ol>

    <?php if ($debug && $detail !== ''): ?>
      <pre style="margin:0 0 1.2rem;padding:1rem;background:#102A43;color:#D9E2EC;
                  border-radius:10px;font:13px/1.5 ui-monospace,monospace;
                  white-space:pre-wrap;word-break:break-word"><?= e($detail) ?></pre>
      <p style="margin:0 0 1.2rem;font-size:.86rem;color:#829AB1">
        That detail is only shown because <code>APP_DEBUG</code> is on. Turn it off before launch.
      </p>
    <?php endif; ?>

    <p style="margin:0;font-size:.86rem;color:#829AB1">
      The full instructions are in <strong>README.md</strong>, under “Deploy to Vercel”.
    </p>
  </div>
</div>
