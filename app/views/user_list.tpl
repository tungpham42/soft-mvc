<h1>{$title}</h1>
<ul>
{foreach $users as $user}
    <li>{$user.name} ({$user.email})</li>
{foreachelse}
    <li>No users found.</li>
{/foreach}
</ul>