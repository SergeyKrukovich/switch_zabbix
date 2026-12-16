# Switch ports widget for Zabbix 7.0

A dashboard widget that displays switch interfaces as port cards with an RJ-45
icon, configurable port label, operational status, and incoming/outgoing
traffic.

## Requirements

- Zabbix 7.0
- A monitored switch with interface items whose keys end in a numeric port
  index inside square brackets, for example `custom.in[12]` or
  `net.if.in[ifInOctets.12]`.

## Configure item keys

For each role (port description, status, incoming traffic, outgoing traffic,
and CRC), click **Select**. In the **Items** dialog, choose a host in the host
filter to load its items, including items inherited from linked templates,
then select the reference item. The widget matches its key on the active host,
replacing the numeric port index automatically. Leave a role empty if you do
not need it. A status item should return the standard `ifOperStatus` values
from 1 to 7.

When updating an existing widget, open its settings and save once to migrate
previously selected items.

By default ports are labeled sequentially as `Port 1`, `Port 2`, etc. You can
instead label them using a tag on the selected description item: choose the
tag name offered in **Port label tag**. The matching port item's tag value is
then used as its label.

Choose the available items in **Hover data items**, then configure **Show on
hover** as a table of rows with a label and item. Use **Add** or **Remove** to
change the rows. The selected item's key must end with a numeric port index in
square brackets, such as `net.if.in[ifInOctets.1]`; the widget uses the
matching key for each port. Existing incoming traffic, outgoing traffic, and
CRC selections are migrated to hover rows automatically. Set **Ports per
row** to a value from 1 to 12. The hover panel uses a light-gray background
for readability.

The widget itself on the dashboard is the live preview; the settings dialog
does not render a separate sample panel.

The widget also displays the host name, its primary interface IP address, and
the latest value of the host item with key `sysDescr.0` (when available).
Each port's bottom-edge status bar uses green for Up, gray for Down, yellow
for transitional states, and gray when the status is unknown.
Card backgrounds and text adapt to the selected Zabbix theme, including dark
themes.

The grid uses the configured number of columns (1 to 12) within the widget width.

## Port status

The status comes from the SNMP `ifOperStatus` value:

| State | Meaning | Indicator |
| --- | --- | --- |
| Up | Interface is operational | Green |
| Down | Interface is down | Gray |
| Testing | Interface is in testing mode | Yellow |
| Unknown | Status cannot be determined | Gray |
| Dormant | Interface is waiting for an external action | Yellow |
| Not present | Interface hardware is missing | Gray |
| Lower layer down | A lower-layer interface is down | Gray |
| No data | No recent status value is available | Gray |

## Install

1. Copy this module directory to `<zabbix frontend>/modules/switch_ports`.
2. In Zabbix, open **Administration → General → Modules** and scan the module
   directory.
3. Enable **Switch ports**.
4. Add the **Switch ports** widget to a dashboard.

On a host/template dashboard, the widget automatically uses that dashboard's
current host context. This allows one dashboard (opened for example from a
network map) to show the ports of whichever host was opened. On a regular
dashboard, select **Override host** in the widget settings.
