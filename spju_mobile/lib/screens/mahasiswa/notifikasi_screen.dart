import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/auth_provider.dart';
import '../../providers/notifikasi_provider.dart';
import '../../models/notifikasi_model.dart';

class MahasiswaNotifikasiScreen extends StatefulWidget {
  const MahasiswaNotifikasiScreen({super.key});

  @override
  State<MahasiswaNotifikasiScreen> createState() => _MahasiswaNotifikasiScreenState();
}

class _MahasiswaNotifikasiScreenState extends State<MahasiswaNotifikasiScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _loadNotifications();
    });
  }

  void _loadNotifications() {
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final token = authProvider.token ?? '';
    if (token.isNotEmpty) {
      Provider.of<NotifikasiProvider>(context, listen: false)
          .fetchMahasiswaNotifikasi(token);
    }
  }

  void _showNotificationDetail(BuildContext context, NotifikasiModel notif, String token) {
    // 1. Mark as read immediately on tap if unread
    if (!notif.sudahDibaca && token.isNotEmpty) {
      Provider.of<NotifikasiProvider>(context, listen: false).markRead(token, notif.id);
    }

    // 2. Show detailed dialog
    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(notif.judul),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (notif.sentAt != null)
                Text(
                  'Terkirim: ${notif.sentAt}',
                  style: const TextStyle(fontSize: 11, color: Colors.grey),
                ),
              const SizedBox(height: 12),
              Text(notif.pesan),
            ],
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(context),
              child: const Text('Tutup'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context);
    final token = authProvider.token ?? '';
    final notifikasiProvider = Provider.of<NotifikasiProvider>(context);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifikasi'),
        backgroundColor: const Color(0xff1E3A5F),
        foregroundColor: Colors.white,
      ),
      body: RefreshIndicator(
        onRefresh: () async {
          if (token.isNotEmpty) {
            final notifikasiProvider = Provider.of<NotifikasiProvider>(context, listen: false);
            await notifikasiProvider.fetchMahasiswaNotifikasi(token);
            await notifikasiProvider.fetchMahasiswaUnreadCount(token);
          }
        },
        child: _buildBody(notifikasiProvider, token),
      ),
    );
  }

  Widget _buildBody(NotifikasiProvider provider, String token) {
    if (provider.isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (provider.error != null) {
      return SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Text(
                  provider.error!,
                  style: const TextStyle(color: Colors.red),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 12),
                ElevatedButton.icon(
                  onPressed: _loadNotifications,
                  icon: const Icon(Icons.refresh),
                  label: const Text('Coba Lagi'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xff1E3A5F),
                    foregroundColor: Colors.white,
                  ),
                )
              ],
            ),
          ),
        ),
      );
    }

    if (provider.notifList.isEmpty) {
      return ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        children: const [
          Padding(
            padding: EdgeInsets.symmetric(vertical: 64.0, horizontal: 24.0),
            child: Center(
              child: Text(
                'Belum ada notifikasi',
                style: TextStyle(color: Colors.grey, fontStyle: FontStyle.italic),
                textAlign: TextAlign.center,
              ),
            ),
          ),
        ],
      );
    }

    return ListView.builder(
      physics: const AlwaysScrollableScrollPhysics(),
      padding: const EdgeInsets.all(12.0),
      itemCount: provider.notifList.length,
      itemBuilder: (context, index) {
        final notif = provider.notifList[index];
        return Card(
          margin: const EdgeInsets.only(bottom: 10),
          elevation: 1,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
            side: BorderSide(
              color: notif.sudahDibaca ? Colors.transparent : const Color(0xff1E3A5F).withValues(alpha: 0.2),
              width: 1,
            ),
          ),
          child: ListTile(
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            leading: CircleAvatar(
              backgroundColor: notif.sudahDibaca
                  ? Colors.grey[200]
                  : const Color(0xff1E3A5F).withValues(alpha: 0.1),
              child: Icon(
                notif.sudahDibaca ? Icons.notifications_none : Icons.notifications_active,
                color: notif.sudahDibaca ? Colors.grey : const Color(0xff1E3A5F),
              ),
            ),
            title: Text(
              notif.judul,
              style: TextStyle(
                fontWeight: notif.sudahDibaca ? FontWeight.normal : FontWeight.bold,
                fontSize: 14,
              ),
            ),
            subtitle: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const SizedBox(height: 4),
                Text(
                  notif.pesan,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 12),
                ),
                if (notif.sentAt != null) ...[
                  const SizedBox(height: 6),
                  Text(
                    notif.sentAt!,
                    style: const TextStyle(fontSize: 10, color: Colors.grey),
                  ),
                ],
              ],
            ),
            trailing: notif.sudahDibaca
                ? null
                : Container(
                    width: 10,
                    height: 10,
                    decoration: const BoxDecoration(
                      color: Color(0xff1E3A5F),
                      shape: BoxShape.circle,
                    ),
                  ),
            onTap: () => _showNotificationDetail(context, notif, token),
          ),
        );
      },
    );
  }
}
