<h1>📦 Device Provisioning Server</h1>

<p>
A lightweight and flexible <b>device provisioning server</b> built using 
<b>PHP + MySQL</b>.  
Designed for VoIP devices like <i>Yealink, Grandstream, Fanvil, Cisco</i>,
or <b>any hardware</b> that downloads its configuration from a provisioning URL.
</p>

<hr>

<h2>🚀 How Provisioning Works</h2>

<ol>
  <li>Device boots</li>
  <li>Sends a request to provisioning URL:<br>
      <code>http://yourserver/provision/index.php?mac=&lt;mac&gt;&file=&lt;filename&gt;</code>
  </li>
  <li>Server checks MAC address in the database</li>
  <li>Selects correct template based on vendor</li>
  <li>Injects SIP credentials and device settings</li>
  <li>Returns configuration file to device</li>
  <li>Device applies and auto-configures</li>
</ol>

<hr>

<h2>🗂️ Folder Structure</h2>

<pre>
/provision
    ├── index.php               (Main provisioning logic)
    ├── config.php              (Database connection)
    ├── templates/
    │       ├── yealink.php
    │       └── grandstream.php
    └── api/
           ├── add_device.php
           └── get_device.php
</pre>

<hr>

<h2>🛢️ Database Structure</h2>

<table>
<tr><td><b>Column</b></td><td><b>Description</b></td></tr>
<tr><td>mac</td><td>MAC address (lowercase, no colons)</td></tr>
<tr><td>vendor</td><td>Device vendor (yealink, fanvil, grandstream)</td></tr>
<tr><td>model</td><td>Device model</td></tr>
<tr><td>sip_user</td><td>SIP username</td></tr>
<tr><td>sip_pass</td><td>SIP password</td></tr>
<tr><td>sip_server</td><td>PBX or VoIP server</td></tr>
<tr><td>display_name</td><td>User-friendly name</td></tr>
</table>

<hr>

<h2>🔧 Provisioning Endpoint</h2>

<p><b>GET /provision/index.php</b></p>

<p>Example:</p>

<pre>
http://localhost/provision/index.php?mac=001565abcd01&file=001565abcd01.cfg
</pre>

<h3>Parameters</h3>

<ul>
<li><b>mac</b> → Device MAC (required)</li>
<li><b>file</b> → Config file name device is requesting (required)</li>
<li><b>vendor</b> → Optional manual vendor override</li>
</ul>

<h3>Success Response</h3>
<p>Returns .cfg or .xml config file</p>

<h3>Error Response</h3>
<pre>Device not registered</pre>

<hr>

<h2>🧪 Example Provisioning URLs</h2>

<pre>
Yealink:
http://localhost/provision/index.php?mac=001565abcd01&file=001565abcd01.cfg

Grandstream:
http://localhost/provision/index.php?mac=000b828aa872&file=cfg000b828aa872
</pre>

<hr>

<h2>📄 Template Example (Yealink)</h2>

<pre>
account.1.enable = 1
account.1.label = {{display_name}}
account.1.user_name = {{sip_user}}
account.1.password = {{sip_pass}}
account.1.sip_server.1.address = {{sip_server}}
</pre>

<hr>

<h2>🔌 REST API – Add Device</h2>

<p><b>POST /provision/api/add_device.php</b></p>

<p>JSON Body:</p>

<pre>
{
  "mac": "aabbccddeeff",
  "vendor": "yealink",
  "model": "T31G",
  "sip_user": "3002",
  "sip_pass": "3002pass",
  "sip_server": "192.168.1.10",
  "display_name": "John Doe"
}
</pre>

<p>Response:</p>

<pre>
{
  "status": "success",
  "message": "Device added"
}
</pre>

<hr>

<h2>🔍 REST API – Get Device Info</h2>

<p><b>GET /provision/api/get_device.php?mac=&lt;mac&gt;</b></p>

<p>Example:</p>

<pre>
http://localhost/provision/api/get_device.php?mac=001565abcd01
</pre>

<p>Response:</p>

<pre>
{
  "mac": "001565abcd01",
  "vendor": "yealink",
  "model": "T31G",
  "sip_user": "2001",
  "sip_pass": "2001pass",
  "sip_server": "192.168.1.10",
  "display_name": "Office Desk"
}
</pre>

<hr>

<h2>🛢️ SQL Query to Create Devices Table</h2>

<pre>
CREATE TABLE `devices` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `mac` VARCHAR(50) NOT NULL,
  `vendor` VARCHAR(50) NOT NULL,
  `model` VARCHAR(50) DEFAULT NULL,
  `sip_user` VARCHAR(50) NOT NULL,
  `sip_pass` VARCHAR(100) NOT NULL,
  `sip_server` VARCHAR(100) NOT NULL,
  `display_name` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mac_unique` (`mac`)
);
</pre>

<p>
This table stores device provisioning information such as:
</p>

<ul>
  <li><b>MAC Address</b> – unique device identifier</li>
  <li><b>Vendor</b> – device manufacturer</li>
  <li><b>Model</b> – device model</li>
  <li><b>SIP Username</b></li>
  <li><b>SIP Password</b></li>
  <li><b>SIP Server Address</b></li>
  <li><b>Display Name</b> – text shown on phone</li>
</ul>

<hr>

<h2>📚 Full Provisioning Workflow</h2>

<ol>
<li>Admin registers device (API or manually)</li>
<li>Device boots up</li>
<li>Calls provisioning URL</li>
<li>Server fetches device record</li>
<li>Chooses correct vendor template</li>
<li>Generates config file</li>
<li>Device applies config</li>
</ol>

<hr>

<h2>🔐 Security Recommendations</h2>

<ul>
<li>Use HTTPS</li>
<li>Restrict endpoint by IP</li>
<li>Add authentication</li>
<li>Disable directory listing</li>
<li>Log unknown MAC requests</li>
</ul>

<hr>

<h2>🧑‍💻 License</h2>
<p>MIT License – free to use and modify.</p>


